// Content script runs on every page
// Currently minimal - can be extended for advanced page interaction

console.log('TrackFlow content script loaded');

// Listen for messages from background script if needed
chrome.runtime.onMessage.addListener((request, sender, sendResponse) => {
    if (request.action === 'pageInfo') {
        sendResponse({
            url: window.location.href,
            title: document.title
        });
    }
    return true;
});