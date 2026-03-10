const API_URL = 'http://localhost:8000/api';

const tableBody = document.getElementById('historyTableBody');
const buttons = document.querySelectorAll('.filter-btn');

/* ---------------- DEFAULT LOAD ---------------- */
document.addEventListener('DOMContentLoaded', () => {
    loadHistory('today');
});

/* ---------------- FILTER BUTTONS ---------------- */
buttons.forEach(btn => {
    btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        loadHistory(btn.dataset.type);
    });
});

/* ---------------- LOAD HISTORY ---------------- */
async function loadHistory(type) {
    tableBody.innerHTML =
        '<tr><td colspan="4">Loading...</td></tr>';

    const token = await getToken();
    if (!token) {
        tableBody.innerHTML =
            '<tr><td colspan="4">User not authenticated</td></tr>';
        return;
    }

    try {
        const res = await fetch(
            `${API_URL}/tracking-history?type=${type}`,
            {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: 'application/json'
                }
            }
        );

        if (!res.ok) throw new Error('Failed to load history');

        const data = await res.json();
        renderTable(data);
    } catch (err) {
        tableBody.innerHTML =
            '<tr><td colspan="4">Error loading history</td></tr>';
        console.error(err);
    }
}

/* ---------------- RENDER TABLE ---------------- */
function renderTable(data) {
    tableBody.innerHTML = '';

    if (!Array.isArray(data) || data.length === 0) {
        tableBody.innerHTML =
            '<tr><td colspan="4">No data found</td></tr>';
        return;
    }

    data.forEach(row => {
        const tr = document.createElement('tr');

        const date = formatDate(row.date);
        const pageTitle = row.page_title || 'Untitled';
        const pageUrl = row.page_url || '#';
        const timeSpent = formatTime(row.total_time || 0);

        tr.innerHTML = `
            <td>${date}</td>
            <td>${escapeHtml(pageTitle)}</td>
            <td>
                <a href="${pageUrl}"
                   class="url-link"
                   target="_blank"
                   title="${pageUrl}">
                   ${pageUrl}
                </a>
            </td>
            <td>${timeSpent}</td>
        `;

        tableBody.appendChild(tr);
    });
}

/* ---------------- HELPERS ---------------- */
function formatTime(seconds) {
    if (!seconds || seconds < 1) {
        return '0 sec';
    }

    if (seconds < 60) {
        return `${seconds} sec`;
    }

    const mins = Math.floor(seconds / 60);
    const remainingSec = seconds % 60;

    if (mins < 60) {
        return remainingSec > 0
            ? `${mins} min ${remainingSec} sec`
            : `${mins} min`;
    }

    const hrs = Math.floor(mins / 60);
    const remainingMin = mins % 60;

    return `${hrs}h ${remainingMin}m`;
}


function formatDate(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

function getToken() {
    return new Promise(resolve => {
        chrome.storage.local.get('authToken', res => {
            resolve(res.authToken || null);
        });
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
