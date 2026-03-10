const API_URL = 'http://localhost:8000/api';

// ---------------- DOM ELEMENTS ----------------
const authSection = document.getElementById('authSection');
const dashboardSection = document.getElementById('dashboardSection');
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const messageDiv = document.getElementById('message');

// Auth
const loginEmail = document.getElementById('loginEmail');
const loginPassword = document.getElementById('loginPassword');
const loginBtn = document.getElementById('loginBtn');
const registerName = document.getElementById('registerName');
const registerEmail = document.getElementById('registerEmail');
const registerPassword = document.getElementById('registerPassword');
const registerPasswordConfirm = document.getElementById('registerPasswordConfirm');
const registerBtn = document.getElementById('registerBtn');
const showRegisterLink = document.getElementById('showRegister');
const showLoginLink = document.getElementById('showLogin');

// Dashboard
const userName = document.getElementById('userName');
const trackingToggle = document.getElementById('trackingToggle');
const trackingStatus = document.getElementById('trackingStatus');
const statusDot = document.getElementById('statusDot');
const currentUrl = document.getElementById('currentUrl');
const currentTime = document.getElementById('currentTime');
const logoutBtn = document.getElementById('logoutBtn');

// History
const historyBtn = document.getElementById('historyBtn');
const historySection = document.getElementById('historySection');
const historyList = document.getElementById('historyList');

let historyVisible = false;

// ---------------- INIT ----------------
document.addEventListener('DOMContentLoaded', init);

async function init() {
    const token = await getStorageData('authToken');
    const user = await getStorageData('user');

    if (token && user) {
        showDashboard(user);
    } else {
        showAuth();
    }

    loadTrackingState();
    updateCurrentPageInfo();
}

// ---------------- AUTH ----------------
showRegisterLink.addEventListener('click', e => {
    e.preventDefault();
    loginForm.style.display = 'none';
    registerForm.style.display = 'block';
    clearMessage();
});

showLoginLink.addEventListener('click', e => {
    e.preventDefault();
    registerForm.style.display = 'none';
    loginForm.style.display = 'block';
    clearMessage();
});

loginBtn.addEventListener('click', async () => {
    const email = loginEmail.value.trim();
    const password = loginPassword.value;

    if (!email || !password) {
        showMessage('Please fill all fields', 'error');
        return;
    }

    try {
        const res = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const data = await res.json();

        if (data.success) {
            await setStorageData('authToken', data.token);
            await setStorageData('user', data.user);
            showDashboard(data.user);
        } else {
            showMessage(data.message || 'Login failed', 'error');
        }
    } catch {
        showMessage('Backend not running', 'error');
    }
});

registerBtn.addEventListener('click', async () => {
    const name = registerName.value.trim();
    const email = registerEmail.value.trim();
    const password = registerPassword.value;
    const confirm = registerPasswordConfirm.value;

    if (!name || !email || !password || password !== confirm) {
        showMessage('Invalid input', 'error');
        return;
    }

    try {
        const res = await fetch(`${API_URL}/register`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name,
                email,
                password,
                password_confirmation: confirm
            })
        });

        const data = await res.json();

        if (data.success) {
            await setStorageData('authToken', data.token);
            await setStorageData('user', data.user);
            showDashboard(data.user);
        } else {
            showMessage(data.message || 'Register failed', 'error');
        }
    } catch {
        showMessage('Backend not running', 'error');
    }
});

// ---------------- DASHBOARD ----------------
function showAuth() {
    authSection.style.display = 'block';
    dashboardSection.style.display = 'none';
}

function showDashboard(user) {
    authSection.style.display = 'none';
    dashboardSection.style.display = 'block';
    userName.textContent = user.name;

    if (historySection) {
        historySection.style.display = 'none';
        historyVisible = false;
        historyBtn.textContent = 'View History';
    }
}

// ---------------- TRACKING ----------------
trackingToggle.addEventListener('change', async e => {
    const enabled = e.target.checked;
    await setStorageData('trackingEnabled', enabled);

    if (enabled) {
        chrome.runtime.sendMessage({ action: 'startTracking' });
        trackingStatus.textContent = 'Tracking Enabled';
        statusDot.classList.add('active');
    } else {
        chrome.runtime.sendMessage({ action: 'stopTracking' });
        chrome.storage.local.remove('track_flow_session');
        trackingStatus.textContent = 'Tracking Disabled';
        statusDot.classList.remove('active');
    }
});

async function loadTrackingState() {
    const enabled = await getStorageData('trackingEnabled');
    trackingToggle.checked = !!enabled;
}

async function updateCurrentPageInfo() {
    const [tab] = await chrome.tabs.query({ active: true, currentWindow: true });

    if (tab) {
        currentUrl.textContent = tab.url;
        chrome.runtime.sendMessage({ action: 'getCurrentTime' }, res => {
            if (res) currentTime.textContent = `Time: ${res.time}s`;
        });
    }

    setTimeout(updateCurrentPageInfo, 1000);
}

// ---------------- HISTORY ----------------
if (historyBtn) {
    historyBtn.addEventListener('click', async () => {
        historyVisible = !historyVisible;

        if (historyVisible) {
            historyBtn.textContent = 'Back to Dashboard';
            historySection.style.display = 'block';
            await loadHistory();
        } else {
            historyBtn.textContent = 'View History';
            historySection.style.display = 'none';
        }
    });
}

async function loadHistory() {
    const token = await getStorageData('authToken');
    if (!token) return;

    try {
        const res = await fetch(`${API_URL}/tracking-history`, {
            headers: { Authorization: `Bearer ${token}` }
        });
        const data = await res.json();
        renderHistory(data);
    } catch {
        historyList.innerHTML = '<p>Error loading history</p>';
    }
}

function renderHistory(data) {
    historyList.innerHTML = '';
    if (!data.length) {
        historyList.innerHTML = '<p>No history found</p>';
        return;
    }

    let lastDate = null;
    data.forEach(row => {
        if (row.date !== lastDate) {
            lastDate = row.date;
            const d = document.createElement('div');
            d.className = 'history-date';
            d.textContent = row.date;
            historyList.appendChild(d);
        }

        const p = document.createElement('div');
        p.className = 'history-item';
        p.textContent = `• ${row.page_url} – ${formatTime(row.total_time)} (${row.views} views)`;
        historyList.appendChild(p);
    });
}

function formatTime(sec) {
    const h = Math.floor(sec / 3600);
    const m = Math.floor((sec % 3600) / 60);
    return h ? `${h}h ${m}m` : `${m}m`;
}

// ---------------- LOGOUT ----------------
logoutBtn.addEventListener('click', async () => {
    await chrome.storage.local.clear();
    chrome.runtime.sendMessage({ action: 'stopTracking' });
    showAuth();
});

// ---------------- UTILS ----------------
function showMessage(text, type) {
    messageDiv.textContent = text;
    messageDiv.className = `message ${type}`;
    messageDiv.style.display = 'block';
}

function clearMessage() {
    messageDiv.style.display = 'none';
}

function getStorageData(key) {
    return new Promise(resolve => {
        chrome.storage.local.get([key], res => resolve(res[key]));
    });
}

function setStorageData(key, value) {
    return new Promise(resolve => {
        chrome.storage.local.set({ [key]: value }, resolve);
    });
}
