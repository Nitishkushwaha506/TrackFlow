const API_URL = 'http://localhost:8000/api';

let currentTab = null;
let startTime = null;
let isTracking = false;

/* ---------------- SESSION ---------------- */
async function getSessionId() {
    return new Promise((resolve) => {
        chrome.storage.local.get(['track_flow_session'], (result) => {
            if (result.track_flow_session) {
                resolve(result.track_flow_session);
            } else {
                const newSession =
                    Date.now() + '_' + Math.random().toString(36).substring(2);
                chrome.storage.local.set(
                    { track_flow_session: newSession },
                    () => resolve(newSession)
                );
            }
        });
    });
}

/* ---------------- MESSAGES ---------------- */
chrome.runtime.onMessage.addListener((request, sender, sendResponse) => {

    if (request.action === 'startTracking') {
        startTracking();
        sendResponse({ success: true });
        return true;
    }

    if (request.action === 'stopTracking') {
        stopTracking();
        sendResponse({ success: true });
        return true;
    }

    if (request.action === 'getCurrentTime') {
        const timeSpent = startTime
            ? Math.floor((Date.now() - startTime) / 1000)
            : 0;

        sendResponse({ time: timeSpent });
        return true;
    }
});

/* ---------------- TAB EVENTS ---------------- */
chrome.tabs.onActivated.addListener(async (activeInfo) => {
    await handleTabChange(activeInfo.tabId);
});

chrome.tabs.onUpdated.addListener(async (tabId, changeInfo) => {
    if (changeInfo.status === 'complete') {
        const activeTab = await chrome.tabs.query({ active: true, currentWindow: true });
        if (activeTab[0] && activeTab[0].id === tabId) {
            await handleTabChange(tabId);
        }
    }
});

chrome.windows.onFocusChanged.addListener(async (windowId) => {
    if (windowId === chrome.windows.WINDOW_ID_NONE) {
        await saveCurrentPageTracking();
        isTracking = false;
    } else {
        const tabs = await chrome.tabs.query({ active: true, windowId });
        if (tabs[0]) {
            await handleTabChange(tabs[0].id);
        }
    }
});

/* ---------------- CORE LOGIC ---------------- */
async function handleTabChange(tabId) {
    const trackingEnabled = await getStorageData('trackingEnabled');
    if (!trackingEnabled) return;

    // save old page
    await saveCurrentPageTracking();

    let tab;
    try {
        tab = await chrome.tabs.get(tabId);
    } catch (err) {
        // 🔥 TAB CLOSED → IGNORE
        return;
    }

    if (shouldTrackUrl(tab.url)) {
        currentTab = {
            url: tab.url,
            title: tab.title || 'Untitled'
        };
        startTime = Date.now();
        isTracking = true;
    } else {
        currentTab = null;
        startTime = null;
        isTracking = false;
    }
}

/* ---------------- SAVE TRACKING ---------------- */
async function saveCurrentPageTracking() {
    if (!currentTab || !startTime || !isTracking) return;

    const timeSpent = Math.floor((Date.now() - startTime) / 1000);
    if (timeSpent < 1) return;

    const token = await getStorageData('authToken');
    if (!token) return;

    const sessionId = await getSessionId();

    try {
        await fetch(`${API_URL}/page-tracks`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                session_id: sessionId,
                page_url: currentTab.url,
                page_title: currentTab.title,
                time_spent: timeSpent
            })
        });
    } catch (error) {
        console.error('Tracking save failed:', error);
    }
}

/* ---------------- START / STOP ---------------- */
function startTracking() {
    chrome.tabs.query({ active: true, currentWindow: true }, async (tabs) => {
        if (tabs[0]) {
            await handleTabChange(tabs[0].id);
        }
    });
}

async function stopTracking() {
    try {
        await saveCurrentPageTracking();
    } catch (e) {
        console.warn('Safe stop, tab missing');
    }

    currentTab = null;
    startTime = null;
    isTracking = false;
}

/* ---------------- HELPERS ---------------- */
function shouldTrackUrl(url) {
    if (!url) return false;

    const ignorePatterns = [
        'chrome://',
        'chrome-extension://',
        'about:',
        'edge://',
        'browser://'
    ];

    return !ignorePatterns.some(pattern => url.startsWith(pattern));
}

function getStorageData(key) {
    return new Promise((resolve) => {
        chrome.storage.local.get([key], (result) => {
            resolve(result[key]);
        });
    });
}

/* ---------------- CLEANUP ---------------- */
chrome.runtime.onSuspend.addListener(() => {
    saveCurrentPageTracking();
});
