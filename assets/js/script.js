document.addEventListener('DOMContentLoaded', () => {
    // Theme Toggling
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);

    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    }

    // Ajax Form Submission
    const forms = document.querySelectorAll('form[data-ajax="true"]');
    forms.forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Processing...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    alert(result.message);
                    if (result.data && result.data.role) {
                        window.location.href = 'dashboard.php';
                    } else if (result.message.includes('Login')) {
                        window.location.reload();
                    } else if (result.message.includes('Registration')) {
                        window.location.href = 'login.php';
                    }
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An unexpected error occurred.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    });

    // MAP SYSTEM (Leaflet)
    // Check if map container exists and availableFood data is present (defined in inline script in dashboard)
    if (document.getElementById('map') && typeof availableFood !== 'undefined') {
        const map = L.map('map').setView([26.5080, 8.4790], 13); // Illizi, Algeria
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        availableFood.forEach(item => {
            if (item.latitude && item.longitude) {
                const marker = L.marker([item.latitude, item.longitude]).addTo(map);
                marker.bindPopup(`<b>${item.title}</b><br>${item.organization_name}<br>Qty: ${item.quantity}`);
            }
        });
    }
});

// CHAT SYSTEM (Outside DOMContentLoaded so functions are global)
let currentChatContactId = null;
let chatPollInterval = null;

window.startChat = function (donorId, donorName) {
    currentChatContactId = donorId;
    document.getElementById('chatTitle').innerText = 'Chat with ' + donorName;
    document.getElementById('chatBox').style.display = 'flex';
    document.getElementById('chatMessages').innerHTML = '';

    loadMessages();
    if (chatPollInterval) clearInterval(chatPollInterval);
    chatPollInterval = setInterval(loadMessages, 3000); // Poll every 3s
};

window.closeChat = function () {
    document.getElementById('chatBox').style.display = 'none';
    currentChatContactId = null;
    if (chatPollInterval) clearInterval(chatPollInterval);
};

window.sendMessage = async function () {
    const input = document.getElementById('chatInput');
    const msg = input.value.trim();
    if (!msg || !currentChatContactId) return;

    try {
        const formData = new FormData();
        formData.append('action', 'send_message');
        formData.append('receiver_id', currentChatContactId);
        formData.append('message', msg);

        await fetch('chat_api.php', { method: 'POST', body: formData });
        input.value = '';
        loadMessages(); // Immediate refresh
    } catch (e) { console.error(e); }
};

async function loadMessages() {
    if (!currentChatContactId) return;
    try {
        const res = await fetch(`chat_api.php?action=get_messages&contact_id=${currentChatContactId}`);
        const data = await res.json();

        if (data.success && data.messages) {
            const tempDiv = document.createElement('div');
            data.messages.forEach(m => {
                const align = m.direction === 'sent' ? 'flex-end' : 'flex-start';
                const bg = m.direction === 'sent' ? 'var(--primary)' : 'var(--bg-light)';
                const color = m.direction === 'sent' ? 'white' : 'var(--text-color)';

                tempDiv.innerHTML += `
                    <div style="display:flex; justify-content:${align}">
                        <div style="background:${bg}; color:${color}; padding:8px 12px; border-radius:12px; max-width:80%; font-size:0.9rem;">
                            ${m.message}
                        </div>
                    </div>`;
            });
            const chatContainer = document.getElementById('chatMessages');
            if (chatContainer.innerHTML !== tempDiv.innerHTML) {
                chatContainer.innerHTML = tempDiv.innerHTML;
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        }
    } catch (e) { console.error(e); }
}
