// Business Dashboard JavaScript

// Helper function to get CSRF token
function getCsrfToken() {
    const token = document.querySelector('meta[name="csrf-token"]');
    return token ? token.getAttribute('content') : '';
}

// Helper function for API calls
async function apiCall(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json'
        }
    };
    
    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(url, options);
        const result = await response.json();
        
        if (!response.ok) {
            throw new Error(result.message || 'Xəta baş verdi');
        }
        
        return result;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

// Account Menu Toggle
function toggleAccountMenu() {
    const menu = document.getElementById('accountMenu');
    const arrow = document.getElementById('accountMenuArrow');
    if (menu) {
        menu.classList.toggle('hidden');
        if (arrow) {
            arrow.classList.toggle('rotate-180');
        }
    }
}

// Close account menu when clicking outside
document.addEventListener('click', function(event) {
    const menu = document.getElementById('accountMenu');
    const button = event.target.closest('[onclick="toggleAccountMenu()"]');
    if (menu && !menu.contains(event.target) && !button) {
        menu.classList.add('hidden');
        const arrow = document.getElementById('accountMenuArrow');
        if (arrow) {
            arrow.classList.remove('rotate-180');
        }
    }
});

// Tab Switching Function
function switchTab(tabName) {
    // Hide all content tabs
    document.querySelectorAll('.content-tab').forEach(tab => {
        tab.classList.add('hidden');
    });

    // Remove active state from all sidebar buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('bg-pink-500/10', 'text-pink-500', 'active');
        btn.classList.add('text-slate-400', 'hover:bg-slate-800', 'hover:text-white');
    });

    // Show selected content tab
    const contentTab = document.getElementById('content-' + tabName);
    if (contentTab) {
        contentTab.classList.remove('hidden');
    }

    // Add active state to selected sidebar button
    const sidebarBtn = document.getElementById('tab-' + tabName);
    if (sidebarBtn) {
        sidebarBtn.classList.remove('text-slate-400', 'hover:bg-slate-800', 'hover:text-white');
        sidebarBtn.classList.add('bg-pink-500/10', 'text-pink-500', 'active');
    }

    // Initialize charts if overview or sales-report tab is selected
    if (tabName === 'overview') {
        initializeCharts();
    } else if (tabName === 'sales-report') {
        initializeSalesCharts();
    }
}

// Current conversation ID
let currentConversationId = 1;

// Select Conversation Function
function selectConversation(conversationId) {
    // Remove active state from all conversations
    document.querySelectorAll('.conversation-item').forEach(item => {
        item.classList.remove('bg-slate-800');
    });

    // Add active state to selected conversation
    const selectedItem = document.querySelector(`[data-conversation-id="${conversationId}"]`);
    if (selectedItem) {
        selectedItem.classList.add('bg-slate-800');
    }

    // Update current conversation ID
    currentConversationId = conversationId;

    // Get conversation data
    const conversation = window.conversations?.find(c => c.id === conversationId);
    const messages = window.allChatMessages?.[conversationId] || [];

    // Update chat name and initials
    const chatName = document.getElementById('chatName');
    const chatInitials = document.getElementById('chatInitials');
    
    if (conversation) {
        if (chatName) {
            chatName.textContent = conversation.name;
        }
        if (chatInitials) {
            // Get first 2 letters of conversation name
            const initials = conversation.name.substring(0, 2).toUpperCase();
            chatInitials.textContent = initials;
        }
    }

    // Update chat messages
    const chatMessagesContainer = document.getElementById('chatMessages');
    if (chatMessagesContainer && messages.length > 0) {
        // Clear existing messages
        chatMessagesContainer.innerHTML = '';

        // Add messages for this conversation
        messages.forEach(msg => {
            const messageDiv = document.createElement('div');
            messageDiv.className = `flex ${msg.isMe ? 'justify-end' : 'justify-start'}`;
            messageDiv.innerHTML = `
                <div class="max-w-[85%] ${msg.isMe ? 'bg-pink-500 text-white' : 'bg-slate-800 text-white'} rounded-lg p-3">
                    <p class="text-sm">${escapeHtml(msg.message)}</p>
                    <p class="text-xs mt-1 ${msg.isMe ? 'text-pink-200' : 'text-slate-400'}">${escapeHtml(msg.time)}</p>
                </div>
            `;
            chatMessagesContainer.appendChild(messageDiv);
        });

        // Scroll to bottom
        chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
    }
}

// Send Message Function with Chatbot Integration
function sendMessage() {
    const input = document.getElementById('messageInput');
    if (!input || !input.value.trim()) {
        return;
    }

    const userMessage = input.value.trim();
    const chatMessages = document.getElementById('chatMessages');
    const now = new Date();
    const time = now.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit'
    });

    // Display user message with status
    const userMessageDiv = document.createElement('div');
    userMessageDiv.className = 'flex justify-end message-item';
    userMessageDiv.setAttribute('data-message-id', Date.now());
    userMessageDiv.innerHTML = `
        <div class="max-w-[85%] bg-pink-500 text-white rounded-lg p-3 relative group">
            <p class="text-sm">${escapeHtml(userMessage)}</p>
            <div class="flex items-center justify-end mt-1">
                <p class="text-xs text-pink-200">${time}</p>
                <span class="text-xs ml-2 text-pink-200" data-status="sending">⏳</span>
            </div>
            <button onclick="deleteMessage(this.closest('.message-item'))" 
                class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 p-1 hover:bg-pink-600 rounded transition-opacity"
                title="Delete message">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    `;
    chatMessages.appendChild(userMessageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
    
    // Update status to sent after a short delay
    setTimeout(() => {
        updateMessageStatus(userMessageDiv, 'sent');
    }, 500);

    // Clear input
    input.value = '';
    input.disabled = true;

    // Show typing indicator
    const typingIndicator = document.createElement('div');
    typingIndicator.className = 'flex justify-start';
    typingIndicator.id = 'typing-indicator';
    typingIndicator.innerHTML = `
        <div class="max-w-[85%] bg-slate-800 text-white rounded-lg p-3">
            <div class="flex items-center gap-1">
                <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                <div class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
            </div>
        </div>
    `;
    chatMessages.appendChild(typingIndicator);
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Send message to chatbot API
    fetch('/api/chat/message', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({
            message: userMessage,
            conversation_id: currentConversationId
        })
    })
    .then(response => response.json())
    .then(data => {
        // Remove typing indicator
        const indicator = document.getElementById('typing-indicator');
        if (indicator) {
            indicator.remove();
        }

        // Update user message status to delivered
        updateMessageStatus(userMessageDiv, 'delivered');
        
        // Update user message status to read after a delay
        setTimeout(() => {
            updateMessageStatus(userMessageDiv, 'read');
        }, 1000);
        
        // Display chatbot response
        const botMessageDiv = document.createElement('div');
        botMessageDiv.className = 'flex justify-start message-item';
        const botTime = new Date().toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });
        botMessageDiv.innerHTML = `
            <div class="max-w-[85%] bg-slate-800 text-white rounded-lg p-3">
                <p class="text-sm">${escapeHtml(data.message || 'Sorry, an error occurred.')}</p>
                <p class="text-xs mt-1 text-slate-400">${botTime}</p>
            </div>
        `;
        chatMessages.appendChild(botMessageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // Re-enable input
        input.disabled = false;
        input.focus();
    })
    .catch(error => {
        console.error('Chatbot error:', error);
        
        // Remove typing indicator
        const indicator = document.getElementById('typing-indicator');
        if (indicator) {
            indicator.remove();
        }

        // Display error message
        const errorMessageDiv = document.createElement('div');
        errorMessageDiv.className = 'flex justify-start';
        const errorTime = new Date().toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });
        errorMessageDiv.innerHTML = `
            <div class="max-w-[85%] bg-red-500/20 border border-red-500/30 text-red-400 rounded-lg p-3">
                <p class="text-sm">An error occurred. Please try again.</p>
                <p class="text-xs mt-1 text-red-300">${errorTime}</p>
            </div>
        `;
        chatMessages.appendChild(errorMessageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // Re-enable input
        input.disabled = false;
        input.focus();
    });
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ============ Messages Tab Functions ============

// Search Conversations
function searchConversations(searchTerm) {
    const conversations = document.querySelectorAll('.conversation-item');
    const term = searchTerm.toLowerCase().trim();
    
    conversations.forEach(conversation => {
        const name = conversation.querySelector('span.text-white')?.textContent.toLowerCase() || '';
        const message = conversation.querySelector('p.text-xs')?.textContent.toLowerCase() || '';
        const status = conversation.querySelector('span.inline-block')?.textContent.toLowerCase() || '';
        
        if (name.includes(term) || message.includes(term) || status.includes(term)) {
            conversation.style.display = '';
        } else {
            conversation.style.display = 'none';
        }
    });
}

// Toggle Emoji Picker
function toggleEmojiPicker() {
    const emojiPicker = document.getElementById('emojiPicker');
    if (emojiPicker) {
        emojiPicker.classList.toggle('hidden');
    }
}

// Insert Emoji
function insertEmoji(emoji) {
    const input = document.getElementById('messageInput');
    if (input) {
        const cursorPos = input.selectionStart;
        const textBefore = input.value.substring(0, cursorPos);
        const textAfter = input.value.substring(input.selectionEnd);
        input.value = textBefore + emoji + textAfter;
        input.focus();
        input.setSelectionRange(cursorPos + emoji.length, cursorPos + emoji.length);
    }
    
    // Close emoji picker after insertion
    const emojiPicker = document.getElementById('emojiPicker');
    if (emojiPicker) {
        emojiPicker.classList.add('hidden');
    }
}

// Close emoji picker when clicking outside
document.addEventListener('click', function(event) {
    const emojiPicker = document.getElementById('emojiPicker');
    const emojiButton = event.target.closest('[onclick="toggleEmojiPicker()"]');
    
    if (emojiPicker && !emojiPicker.contains(event.target) && !emojiButton) {
        emojiPicker.classList.add('hidden');
    }
});

// Add message status indicator
function addMessageStatus(messageDiv, status = 'sent') {
    const statusIcon = {
        'sending': '⏳',
        'sent': '✓',
        'delivered': '✓✓',
        'read': '✓✓',
        'error': '✗'
    };
    
    const statusColor = {
        'sending': 'text-slate-400',
        'sent': 'text-slate-400',
        'delivered': 'text-slate-400',
        'read': 'text-pink-400',
        'error': 'text-red-400'
    };
    
    const statusElement = document.createElement('span');
    statusElement.className = `text-xs ml-2 ${statusColor[status] || statusColor.sent}`;
    statusElement.textContent = statusIcon[status] || statusIcon.sent;
    statusElement.setAttribute('data-status', status);
    
    const timeElement = messageDiv.querySelector('p.text-xs');
    if (timeElement) {
        timeElement.appendChild(statusElement);
    }
}

// Update message status
function updateMessageStatus(messageDiv, newStatus) {
    const statusElement = messageDiv.querySelector('[data-status]');
    if (statusElement) {
        const statusIcon = {
            'sending': '⏳',
            'sent': '✓',
            'delivered': '✓✓',
            'read': '✓✓',
            'error': '✗'
        };
        
        const statusColor = {
            'sending': 'text-slate-400',
            'sent': 'text-slate-400',
            'delivered': 'text-slate-400',
            'read': 'text-pink-400',
            'error': 'text-red-400'
        };
        
        statusElement.textContent = statusIcon[newStatus] || statusIcon.sent;
        statusElement.className = `text-xs ml-2 ${statusColor[newStatus] || statusColor.sent}`;
        statusElement.setAttribute('data-status', newStatus);
    }
}

// Delete message
function deleteMessage(messageDiv) {
    if (confirm('Are you sure you want to delete this message?')) {
        messageDiv.style.transition = 'opacity 0.3s';
        messageDiv.style.opacity = '0';
        setTimeout(() => {
            messageDiv.remove();
        }, 300);
    }
}

// Add date separator
function addDateSeparator(date) {
    const chatMessages = document.getElementById('chatMessages');
    if (!chatMessages) return;
    
    const dateDiv = document.createElement('div');
    dateDiv.className = 'flex justify-center my-4';
    dateDiv.innerHTML = `
        <div class="px-3 py-1 bg-slate-800 border border-slate-700 rounded-full">
            <span class="text-xs text-slate-400">${date}</span>
        </div>
    `;
    chatMessages.appendChild(dateDiv);
}

// Format message time with date separator
function formatMessageTime(date) {
    const now = new Date();
    const messageDate = new Date(date);
    const diffTime = Math.abs(now - messageDate);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) {
        return 'Today';
    } else if (diffDays === 1) {
        return 'Yesterday';
    } else if (diffDays < 7) {
        return messageDate.toLocaleDateString('en-US', { weekday: 'long' });
    } else {
        return messageDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }
}

// Helper function to reset canvas
function resetCanvas(canvas) {
    if (!canvas) return;
    if (canvas.chart) {
        canvas.chart.destroy();
        canvas.chart = null;
    }
    // Get dimensions before clearing
    const width = canvas.width || canvas.offsetWidth;
    const height = canvas.height || canvas.offsetHeight;
    // Reset canvas dimensions and styles
    canvas.removeAttribute('style');
    canvas.removeAttribute('width');
    canvas.removeAttribute('height');
    const ctx = canvas.getContext('2d');
    if (ctx && width && height) {
        ctx.clearRect(0, 0, width, height);
    }
}

// Get current theme
function getTheme() {
    return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
}

// Chart.js Configuration with theme support
function getChartOptions() {
    const isDark = getTheme() === 'dark';
    
    return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: isDark ? '#cbd5e1' : '#475569'
                }
            },
            tooltip: {
                backgroundColor: isDark ? 'rgba(15, 23, 42, 0.9)' : 'rgba(255, 255, 255, 0.95)',
                titleColor: isDark ? '#fff' : '#1e293b',
                bodyColor: isDark ? '#cbd5e1' : '#475569',
                borderColor: isDark ? '#334155' : '#e2e8f0',
                borderWidth: 1
            }
        },
        scales: {
            x: {
                ticks: {
                    color: isDark ? '#94a3b8' : '#64748b'
                },
                grid: {
                    color: isDark ? '#1e293b' : '#e2e8f0'
                }
            },
            y: {
                ticks: {
                    color: isDark ? '#94a3b8' : '#64748b'
                },
                grid: {
                    color: isDark ? '#1e293b' : '#e2e8f0'
                }
            }
        }
    };
}

// Get chart colors based on theme (lighter for light mode)
function getChartColors() {
    const isDark = getTheme() === 'dark';
    
    return {
        green: isDark ? '#10b981' : '#059669',
        red: isDark ? '#ef4444' : '#dc2626',
        purple: isDark ? '#8b5cf6' : '#7c3aed',
        pink: isDark ? '#ec4899' : '#db2777',
        blue: isDark ? '#3b82f6' : '#2563eb',
        orange: isDark ? '#f59e0b' : '#d97706',
        yellow: isDark ? '#eab308' : '#ca8a04',
        cyan: isDark ? '#06b6d4' : '#0891b2'
    };
}

// Initialize Sales Report Charts
function initializeSalesCharts() {
    // Destroy existing charts if they exist
    const salesTrendCtx = document.getElementById('salesTrendChart');
    const revenueCategoryCtx = document.getElementById('revenueCategoryChart');

    resetCanvas(salesTrendCtx);
    resetCanvas(revenueCategoryCtx);

    // Wait for tab to be visible before creating charts
    setTimeout(() => {
        // Sales Trend Chart
        if (salesTrendCtx && !salesTrendCtx.chart) {
            const colors = getChartColors();
            const options = getChartOptions();
            salesTrendCtx.chart = new Chart(salesTrendCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                        'Nov', 'Dec'
                    ],
                    datasets: [{
                        label: 'Sales',
                        data: [12000, 19000, 15000, 25000, 22000, 30000, 28000, 35000,
                            32000, 40000, 38000, 45000
                        ],
                        borderColor: colors.pink,
                        backgroundColor: getTheme() === 'dark' ? 'rgba(236, 72, 153, 0.1)' : 'rgba(219, 39, 119, 0.1)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: options
            });
        }

        // Revenue by Category Chart
        if (revenueCategoryCtx && !revenueCategoryCtx.chart) {
            const colors = getChartColors();
            const options = getChartOptions();
            revenueCategoryCtx.chart = new Chart(revenueCategoryCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Software', 'Cloud Services', 'Services', 'Consulting'],
                    datasets: [{
                        data: [45, 25, 20, 10],
                        backgroundColor: [
                            colors.pink,
                            colors.blue,
                            colors.green,
                            colors.orange
                        ]
                    }]
                },
                options: {
                    ...options,
                    plugins: {
                        ...options.plugins,
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: options.plugins.legend.labels.color,
                                padding: 15
                            }
                        }
                    }
                }
            });
        }
    }, 100);
}

// Initialize Charts
function initializeCharts() {
    // Destroy existing charts if they exist
    const visitorCtx = document.getElementById('visitorChart');
    const revenueCtx = document.getElementById('revenueChart');
    const satisfactionCtx = document.getElementById('satisfactionChart');
    const targetCtx = document.getElementById('targetChart');

    resetCanvas(visitorCtx);
    resetCanvas(revenueCtx);
    resetCanvas(satisfactionCtx);
    resetCanvas(targetCtx);

    // Wait for tab to be visible before creating charts
    setTimeout(() => {
        // Visitor Insights Chart (Line Chart)
        if (visitorCtx && !visitorCtx.chart) {
            const colors = getChartColors();
            const options = getChartOptions();
            visitorCtx.chart = new Chart(visitorCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sept', 'Oct',
                        'Nov', 'Dec'
                    ],
                    datasets: [{
                            label: 'Gigs Customers',
                            data: [400, 380, 360, 420, 400, 450, 500, 480, 460, 520, 480, 440],
                            borderColor: colors.green,
                            backgroundColor: getTheme() === 'dark' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(5, 150, 105, 0.1)',
                            borderWidth: 2.5,
                            tension: 0.4
                        },
                        {
                            label: 'New Customers',
                            data: [320, 340, 380, 360, 400, 380, 420, 450, 430, 480, 420, 400],
                            borderColor: colors.red,
                            backgroundColor: getTheme() === 'dark' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(220, 38, 38, 0.1)',
                            borderWidth: 2.5,
                            tension: 0.4
                        },
                        {
                            label: 'Unique Customers',
                            data: [380, 350, 400, 380, 420, 400, 460, 500, 480, 520, 480, 420],
                            borderColor: colors.purple,
                            backgroundColor: getTheme() === 'dark' ? 'rgba(139, 92, 246, 0.1)' : 'rgba(124, 58, 237, 0.1)',
                            borderWidth: 2.5,
                            tension: 0.4
                        }
                    ]
                },
                options: options
            });
        }

        // Revenue Chart (Bar Chart)
        if (revenueCtx && !revenueCtx.chart) {
            const colors = getChartColors();
            const options = getChartOptions();
            revenueCtx.chart = new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday',
                        'Sunday'
                    ],
                    datasets: [{
                            label: 'Offline Sales',
                            data: [180, 220, 280, 320, 360, 380, 420],
                            backgroundColor: colors.green
                        },
                        {
                            label: 'Online Sales',
                            data: [220, 260, 180, 240, 280, 300, 240],
                            backgroundColor: colors.blue
                        }
                    ]
                },
                options: options
            });
        }

        // Satisfaction Chart (Area Chart)
        if (satisfactionCtx && !satisfactionCtx.chart) {
            const colors = getChartColors();
            const options = getChartOptions();
            satisfactionCtx.chart = new Chart(satisfactionCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                        'Nov', 'Dec'
                    ],
                    datasets: [{
                            label: 'Satisfaction',
                            data: [50, 45, 55, 48, 52, 58, 62, 65, 68, 75, 72, 78],
                            borderColor: colors.green,
                            backgroundColor: getTheme() === 'dark' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(5, 150, 105, 0.3)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Baseline',
                            data: [30, 32, 35, 33, 36, 38, 42, 45, 43, 48, 46, 50],
                            borderColor: colors.blue,
                            backgroundColor: getTheme() === 'dark' ? 'rgba(59, 130, 246, 0.3)' : 'rgba(37, 99, 235, 0.3)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: options
            });
        }

        // Target vs Reality Chart (Bar Chart)
        if (targetCtx && !targetCtx.chart) {
            const colors = getChartColors();
            const options = getChartOptions();
            targetCtx.chart = new Chart(targetCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                        'Nov', 'Dec'
                    ],
                    datasets: [{
                            label: 'Reality Sales',
                            data: [320, 340, 360, 380, 400, 420, 460, 480, 440, 460, 500, 520],
                            backgroundColor: colors.yellow
                        },
                        {
                            label: 'Target Sales',
                            data: [280, 300, 340, 360, 380, 400, 440, 460, 420, 440, 480, 500],
                            backgroundColor: colors.green
                        }
                    ]
                },
                options: options
            });
        }
    }, 100);
}

// ============ Overview Tab Functions ============

// Export Overview Data
function exportOverviewData() {
    // Simulate export functionality
    const data = {
        totalSales: '$1k',
        totalOrders: 300,
        productsSold: 5,
        newCustomers: 8
    };
    
    // Create CSV content
    const csv = 'Metric,Value\n' +
        `Total Sales,${data.totalSales}\n` +
        `Total Orders,${data.totalOrders}\n` +
        `Products Sold,${data.productsSold}\n` +
        `New Customers,${data.newCustomers}`;
    
    // Download file
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'overview-report-' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
    window.URL.revokeObjectURL(url);
    
    showNotification('Overview data exported successfully!', 'success');
}

// ============ B2B Tab Functions ============

// Calculate Company Success Rating
function calculateCompanySuccessRating(company) {
    let score = 0;
    
    // Amount score (40 points max)
    const amountStr = (company.amount || '0').replace(/[^0-9.]/g, '');
    const amount = parseFloat(amountStr) || 0;
    if (amount >= 500000) {
        score += 40; // Excellent
    } else if (amount >= 350000) {
        score += 30; // Very Good
    } else if (amount >= 200000) {
        score += 20; // Good
    } else if (amount >= 100000) {
        score += 10; // Average
    }
    
    // Projects score (25 points max)
    const projectsStr = (company.projects || '0').replace(/[^0-9]/g, '');
    const projects = parseInt(projectsStr) || 0;
    if (projects >= 15) {
        score += 25; // Excellent
    } else if (projects >= 10) {
        score += 20; // Very Good
    } else if (projects >= 7) {
        score += 15; // Good
    } else if (projects >= 5) {
        score += 10; // Average
    } else {
        score += 5; // Below Average
    }
    
    // Employee count score (15 points max)
    const employees = company.employees || '';
    if (employees.includes('1000') || employees.includes('5000')) {
        score += 15; // Large company
    } else if (employees.includes('500') || employees.includes('300')) {
        score += 12; // Medium-Large
    } else if (employees.includes('200') || employees.includes('100')) {
        score += 8; // Medium
    } else if (employees.includes('50') || employees.includes('80')) {
        score += 5; // Small-Medium
    }
    
    // Founded/Age score (10 points max)
    const founded = parseInt(company.founded) || new Date().getFullYear();
    const yearsActive = new Date().getFullYear() - founded;
    if (yearsActive >= 8) {
        score += 10; // Very Established
    } else if (yearsActive >= 5) {
        score += 8; // Established
    } else if (yearsActive >= 3) {
        score += 5; // Growing
    } else {
        score += 2; // New
    }
    
    // Status score (10 points max)
    if (company.status === 'Active') {
        score += 10;
    }
    
    // Determine rating
    if (score >= 85) {
        return { rating: 'Excellent', level: 'high', color: 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30', icon: '⭐⭐⭐' };
    } else if (score >= 70) {
        return { rating: 'Very Good', level: 'high', color: 'bg-green-500/20 text-green-400 border-green-500/30', icon: '⭐⭐' };
    } else if (score >= 55) {
        return { rating: 'Good', level: 'medium', color: 'bg-blue-500/20 text-blue-400 border-blue-500/30', icon: '⭐' };
    } else if (score >= 40) {
        return { rating: 'Average', level: 'medium', color: 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30', icon: '○' };
    } else {
        return { rating: 'Growing', level: 'low', color: 'bg-orange-500/20 text-orange-400 border-orange-500/30', icon: '○' };
    }
}

// Search B2B Companies
function searchB2BCompanies(searchTerm) {
    const companies = document.querySelectorAll('#content-b2b .bg-slate-900');
    const term = searchTerm.toLowerCase();
    
    companies.forEach(company => {
        const text = company.textContent.toLowerCase();
        if (text.includes(term)) {
            company.style.display = '';
        } else {
            company.style.display = 'none';
        }
    });
}

// View Company Details
function viewCompanyDetails(companyIndex) {
    console.log('viewCompanyDetails called with index:', companyIndex);
    
    const modal = document.getElementById('companyDetailsModal');
    if (!modal) {
        console.error('Company details modal not found');
        showNotification('Modal not found. Please refresh the page.', 'error');
        return;
    }

    // Get company data from window.b2bCompanies array
    let company;
    if (typeof companyIndex === 'number' && window.b2bCompanies && window.b2bCompanies[companyIndex]) {
        company = window.b2bCompanies[companyIndex];
        console.log('Company data from array:', company);
    } else if (typeof companyIndex === 'object' && companyIndex !== null) {
        // Fallback: if object is passed directly (old method)
        if (companyIndex.dataset && companyIndex.dataset.company) {
            try {
                company = JSON.parse(companyIndex.dataset.company);
            } catch (e) {
                console.error('Error parsing company data:', e);
                showNotification('Error loading company details', 'error');
                return;
            }
        } else if (companyIndex.name) {
            company = companyIndex;
        } else {
            console.error('Invalid company index or data');
            showNotification('Invalid company data', 'error');
            return;
        }
    } else {
        console.error('Invalid argument type:', typeof companyIndex);
        showNotification('Invalid company data', 'error');
        return;
    }

    if (!company || !company.name) {
        console.error('Company data not found or invalid:', company);
        showNotification('Company data not available', 'error');
        return;
    }
    
    console.log('Loading company details for:', company.name);

    // Calculate success rating
    const successRating = calculateCompanySuccessRating(company);

    // Update modal content with company data
    document.getElementById('companyName').textContent = company.name || '-';
    document.getElementById('companyCategory').textContent = company.category || '-';
    document.getElementById('companyDescription').textContent = company.description || 'No description available.';
    document.getElementById('companyType').textContent = company.type || '-';
    document.getElementById('companyStatus').textContent = company.status || '-';
    
    // Update success rating
    const successRatingElement = document.getElementById('companySuccessRating');
    const successIconElement = document.getElementById('companySuccessIcon');
    const successTextElement = document.getElementById('companySuccessText');
    if (successRatingElement && successIconElement && successTextElement) {
        successRatingElement.className = `px-3 py-1 rounded-md text-xs ${successRating.color} border flex items-center gap-1`;
        successIconElement.textContent = successRating.icon;
        successTextElement.textContent = successRating.rating;
        successRatingElement.title = `Success Rating: ${successRating.rating}`;
    }
    document.getElementById('companyAmount').textContent = company.amount || '$0';
    document.getElementById('companyProjects').textContent = company.projects || '0 projects';
    document.getElementById('companyEmployees').textContent = company.employees || '-';
    document.getElementById('companyFounded').textContent = company.founded || '-';
    document.getElementById('companyContact').textContent = company.contact || '-';
    
    // Update company initials
    const initials = (company.name || 'CO').substring(0, 2).toUpperCase();
    document.getElementById('companyInitials').textContent = initials;

    // Update email with mailto link
    const emailElement = document.getElementById('companyEmail');
    if (company.email) {
        emailElement.textContent = company.email;
        emailElement.href = `mailto:${company.email}`;
    } else {
        emailElement.textContent = '-';
        emailElement.href = '#';
    }

    // Update phone with tel link
    const phoneElement = document.getElementById('companyPhone');
    if (company.phone) {
        phoneElement.textContent = company.phone;
        phoneElement.href = `tel:${company.phone.replace(/\s+/g, '')}`;
    } else {
        phoneElement.textContent = '-';
        phoneElement.href = '#';
    }

    // Update address
    document.getElementById('companyAddress').textContent = company.address || '-';

    // Update website with proper URL
    const websiteElement = document.getElementById('companyWebsite');
    if (company.website) {
        let websiteUrl = company.website;
        if (!websiteUrl.startsWith('http://') && !websiteUrl.startsWith('https://')) {
            websiteUrl = 'https://' + websiteUrl;
        }
        websiteElement.textContent = company.website;
        websiteElement.href = websiteUrl;
    } else {
        websiteElement.textContent = '-';
        websiteElement.href = '#';
    }

    // Update since date
    document.getElementById('companySince').textContent = company.since || '-';

    // Show modal
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// Close Company Details Modal
function closeCompanyDetailsModal() {
    const modal = document.getElementById('companyDetailsModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Edit Company (placeholder function)
function editCompany() {
    showNotification('Edit company functionality coming soon!', 'info');
    // In real app, this would open an edit modal or navigate to edit page
}

// Add B2B Company
function openAddB2BModal() {
    const modal = document.getElementById('addB2BModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeAddB2BModal() {
    const modal = document.getElementById('addB2BModal');
    if (modal) {
        modal.classList.add('hidden');
        document.getElementById('b2bForm')?.reset();
    }
}

async function saveB2BCompany() {
    const form = document.getElementById('b2bForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validation
    if (!data.name || !data.category || !data.type) {
        showNotification('Zəhmət olmasa bütün məcburi sahələri doldurun', 'error');
        return;
    }
    
    try {
        await apiCall('/api/business/b2b-companies', 'POST', data);
        showNotification('B2B company added successfully!', 'success');
        closeAddB2BModal();
        // Reload page to show new data
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        showNotification(error.message || 'Xəta baş verdi', 'error');
    }
}

// ============ Order Tab Functions ============

// Search Orders
function searchOrders(searchTerm) {
    const rows = document.querySelectorAll('#content-order tbody tr');
    const term = searchTerm.toLowerCase();
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(term)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Open New Order Modal
function openNewOrderModal() {
    const modal = document.getElementById('newOrderModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeNewOrderModal() {
    const modal = document.getElementById('newOrderModal');
    if (modal) {
        modal.classList.add('hidden');
        document.getElementById('orderForm')?.reset();
    }
}

async function saveOrder() {
    const form = document.getElementById('orderForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validation
    if (!data.customer || !data.product || !data.amount) {
        showNotification('Zəhmət olmasa bütün məcburi sahələri doldurun', 'error');
        return;
    }
    
    // Generate order ID if not provided
    if (!data.order_id) {
        const date = new Date();
        const orderNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        data.order_id = `#ORD-${date.getFullYear()}-${orderNum}`;
    }
    data.id = data.order_id;
    data.quantity = data.quantity || 1;
    data.status = data.status || 'Pending';
    data.statusColor = getStatusColor(data.status);
    data.date = data.date || new Date().toLocaleDateString('az-AZ');
    
    try {
        await apiCall('/api/business/orders', 'POST', data);
        showNotification('Order created successfully!', 'success');
        closeNewOrderModal();
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        showNotification(error.message || 'Xəta baş verdi', 'error');
    }
}

function getStatusColor(status) {
    const colors = {
        'Completed': 'bg-green-500/20 text-green-400 border border-green-500/30',
        'Pending': 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
        'Processing': 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
        'Cancelled': 'bg-red-500/20 text-red-400 border border-red-500/30'
    };
    return colors[status] || colors['Pending'];
}

// View Order Details
function viewOrder(orderId) {
    showNotification(`Viewing order: ${orderId}`, 'info');
    // In real app, open order details modal or navigate to order page
}

// Update Order Status
async function updateOrderStatus(orderId, status) {
    try {
        // Get current order data
        const order = window.orders?.find(o => o.id === orderId || o.order_id === orderId);
        if (!order) {
            throw new Error('Order tapılmadı');
        }
        
        const statusColor = getStatusColor(status);
        await apiCall(`/api/business/orders/${encodeURIComponent(order.id || orderId)}`, 'PUT', {
            ...order,
            status: status,
            statusColor: statusColor
        });
        showNotification(`Order ${orderId} status updated to ${status}`, 'success');
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        showNotification(error.message || 'Xəta baş verdi', 'error');
    }
}

// ============ Products Tab Functions ============

// Open Add Product Modal
function openAddProductModal() {
    const modal = document.getElementById('addProductModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeAddProductModal() {
    const modal = document.getElementById('addProductModal');
    if (modal) {
        modal.classList.add('hidden');
        document.getElementById('productForm')?.reset();
    }
}

async function saveProduct() {
    const form = document.getElementById('productForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validation
    if (!data.name || !data.category || !data.price) {
        showNotification('Zəhmət olmasa bütün məcburi sahələri doldurun', 'error');
        return;
    }
    
    // Set defaults
    data.stock = parseInt(data.stock) || 0;
    data.status = data.status || (data.stock > 0 ? 'Active' : 'Out of Stock');
    data.statusColor = getProductStatusColor(data.status, data.stock);
    data.sales = data.sales || 0;
    
    try {
        await apiCall('/api/business/products', 'POST', data);
        showNotification('Product added successfully!', 'success');
        closeAddProductModal();
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        showNotification(error.message || 'Xəta baş verdi', 'error');
    }
}

function getProductStatusColor(status, stock) {
    if (status === 'Out of Stock' || stock === 0) {
        return 'bg-red-500/20 text-red-400 border border-red-500/30';
    } else if (stock < 15) {
        return 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30';
    }
    return 'bg-green-500/20 text-green-400 border border-green-500/30';
}

// Edit Product
function editProduct(productId) {
    showNotification(`Editing product: ${productId}`, 'info');
    // In real app, open edit modal with product data
}

// Delete Product
async function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product?')) {
        try {
            // Get current product data
            const product = window.products?.find(p => p.id === productId || p.name === productId);
            if (!product || !product.id) {
                throw new Error('Product tapılmadı');
            }
            
            await apiCall(`/api/business/products/${encodeURIComponent(product.id)}`, 'DELETE');
            showNotification(`Product ${productId} deleted successfully`, 'success');
            setTimeout(() => location.reload(), 1000);
        } catch (error) {
            showNotification(error.message || 'Xəta baş verdi', 'error');
        }
    }
}

// ============ Sales Report Tab Functions ============

// Export Sales Report
function exportSalesReport() {
    showNotification('Sales report exported successfully!', 'success');
    // In real app, generate and download report
}

// Filter Sales Report
function filterSalesReport() {
    const modal = document.getElementById('filterSalesModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeFilterSalesModal() {
    const modal = document.getElementById('filterSalesModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function applySalesFilter() {
    const form = document.getElementById('salesFilterForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    showNotification('Filter applied successfully!', 'success');
    closeFilterSalesModal();
    
    console.log('Filter Data:', data);
}

// ============ Settings Tab Functions ============

// Save Settings
function saveSettings() {
    const companyName = document.getElementById('companyName')?.value;
    const email = document.getElementById('email')?.value;
    const phone = document.getElementById('phone')?.value;
    const timezoneSelect = document.getElementById('timezone');
    const timezone = timezoneSelect ? timezoneSelect.value : '';
    
    if (!companyName || !email) {
        showNotification('Please fill in all required fields!', 'error');
        return;
    }
    
    showNotification('Settings saved successfully!', 'success');
    
    console.log('Settings:', { companyName, email, phone, timezone });
}

// Toggle Notification
function toggleNotification(type, element) {
    const isEnabled = element.checked;
    showNotification(`${type} notifications ${isEnabled ? 'enabled' : 'disabled'}`, 'success');
}

// Change Password
function openChangePasswordModal() {
    const modal = document.getElementById('changePasswordModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeChangePasswordModal() {
    const modal = document.getElementById('changePasswordModal');
    if (modal) {
        modal.classList.add('hidden');
        document.getElementById('passwordForm')?.reset();
    }
}

function changePassword() {
    const form = document.getElementById('passwordForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const currentPassword = formData.get('currentPassword');
    const newPassword = formData.get('newPassword');
    const confirmPassword = formData.get('confirmPassword');
    
    if (newPassword !== confirmPassword) {
        showNotification('New passwords do not match!', 'error');
        return;
    }
    
    if (newPassword.length < 8) {
        showNotification('Password must be at least 8 characters!', 'error');
        return;
    }
    
    showNotification('Password changed successfully!', 'success');
    closeChangePasswordModal();
}

// Export Data
function exportData() {
    showNotification('Data export started. You will receive an email when ready.', 'info');
}

// Delete Account
function deleteAccount() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        showNotification('Account deletion requested. Please check your email.', 'warning');
    }
}

// ============ AI Supporter Tab Functions ============

// Store selected company index
let selectedCompanyIndex = null;

// Search AI Supporter Companies
function searchAISupporterCompanies(searchTerm) {
    const resultsDiv = document.getElementById('aiCompanyResults');
    if (!resultsDiv) return;
    
    // Ensure b2bCompanies is an array
    if (!window.b2bCompanies || !Array.isArray(window.b2bCompanies)) {
        window.b2bCompanies = [];
        if (resultsDiv) {
            resultsDiv.innerHTML = '<div class="p-3 text-slate-400 text-sm text-center">No companies available</div>';
            resultsDiv.classList.remove('hidden');
        }
        return;
    }
    
    const term = searchTerm.toLowerCase().trim();
    
    if (term === '') {
        resultsDiv.classList.add('hidden');
        return;
    }
    
    // Filter companies
    const filtered = window.b2bCompanies.filter((company, index) => {
        const name = (company.name || '').toLowerCase();
        const category = (company.category || '').toLowerCase();
        const email = (company.email || '').toLowerCase();
        return name.includes(term) || category.includes(term) || email.includes(term);
    });
    
    // Clear previous results
    resultsDiv.innerHTML = '';
    
    if (filtered.length === 0) {
        resultsDiv.innerHTML = '<div class="p-3 text-slate-400 text-sm text-center">No companies found</div>';
        resultsDiv.classList.remove('hidden');
        return;
    }
    
    // Display results
    filtered.forEach((company, idx) => {
        const originalIndex = window.b2bCompanies.findIndex(c => c.name === company.name);
        const resultItem = document.createElement('button');
        resultItem.className = 'w-full text-left p-3 hover:bg-slate-700 transition-colors border-b border-slate-700 last:border-0';
        resultItem.onclick = () => selectCompanyForAI(originalIndex);
        resultItem.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm flex-shrink-0">
                    ${(company.name || 'CO').substring(0, 2).toUpperCase()}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate">${escapeHtml(company.name || '')}</p>
                    <p class="text-slate-400 text-xs truncate">${escapeHtml(company.category || '')}</p>
                </div>
            </div>
        `;
        resultsDiv.appendChild(resultItem);
    });
    
    resultsDiv.classList.remove('hidden');
}

// Select Company for AI Analysis
function selectCompanyForAI(companyIndex) {
    selectedCompanyIndex = companyIndex;
    const company = window.b2bCompanies && window.b2bCompanies[companyIndex];
    
    if (!company) {
        showNotification('Company data not found', 'error');
        return;
    }
    
    // Hide search results
    const resultsDiv = document.getElementById('aiCompanyResults');
    if (resultsDiv) {
        resultsDiv.classList.add('hidden');
    }
    
    // Clear search input
    const searchInput = document.getElementById('aiCompanySearch');
    if (searchInput) {
        searchInput.value = company.name;
    }
    
    // Show selected company display
    const selectedDisplay = document.getElementById('selectedCompanyDisplay');
    const selectedInitials = document.getElementById('selectedCompanyInitials');
    const selectedName = document.getElementById('selectedCompanyName');
    const selectedCategory = document.getElementById('selectedCompanyCategory');
    
    if (selectedDisplay) {
        selectedDisplay.classList.remove('hidden');
    }
    if (selectedInitials) {
        selectedInitials.textContent = (company.name || 'CO').substring(0, 2).toUpperCase();
    }
    if (selectedName) {
        selectedName.textContent = company.name || '';
    }
    if (selectedCategory) {
        selectedCategory.textContent = company.category || '';
    }
}

// Clear Selected Company
function clearSelectedCompany() {
    selectedCompanyIndex = null;
    const searchInput = document.getElementById('aiCompanySearch');
    const selectedDisplay = document.getElementById('selectedCompanyDisplay');
    const resultsDiv = document.getElementById('aiCompanyResults');
    
    if (searchInput) {
        searchInput.value = '';
    }
    if (selectedDisplay) {
        selectedDisplay.classList.add('hidden');
    }
    if (resultsDiv) {
        resultsDiv.classList.add('hidden');
    }
}

// Analyze Company with AI
function analyzeCompanyWithAI() {
    // Ensure b2bCompanies is an array
    if (!window.b2bCompanies || !Array.isArray(window.b2bCompanies)) {
        window.b2bCompanies = [];
        showNotification('No companies available for analysis', 'error');
        return;
    }
    
    if (selectedCompanyIndex === null || selectedCompanyIndex === undefined) {
        showNotification('Please search and select a company to analyze', 'error');
        return;
    }
    
    const company = window.b2bCompanies[selectedCompanyIndex];
    if (!company) {
        showNotification('Company data not found', 'error');
        return;
    }
    
    // Get UI elements
    const analyzeBtn = document.getElementById('analyzeBtn');
    const analyzeBtnText = document.getElementById('analyzeBtnText');
    const analyzeIcon = document.getElementById('analyzeIcon');
    const analyzeSpinner = document.getElementById('analyzeSpinner');
    const resultsDiv = document.getElementById('aiAnalysisResults');
    const errorDiv = document.getElementById('aiError');
    const errorMessage = document.getElementById('aiErrorMessage');
    
    // Hide previous results/errors
    resultsDiv.classList.add('hidden');
    errorDiv.classList.add('hidden');
    
    // Show loading state
    analyzeBtn.disabled = true;
    analyzeBtnText.textContent = 'Analyzing...';
    analyzeIcon.classList.add('hidden');
    analyzeSpinner.classList.remove('hidden');
    
    // Prepare company data for API
    const companyData = {
        name: company.name || '',
        category: company.category || '',
        type: company.type || '',
        status: company.status || '',
        amount: company.amount || '',
        projects: company.projects || '',
        employees: company.employees || '',
        founded: company.founded || '',
        description: company.description || '',
        contact: company.contact || '',
        email: company.email || '',
        phone: company.phone || '',
        address: company.address || '',
        website: company.website || '',
        since: company.since || ''
    };
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    if (!csrfToken) {
        console.error('CSRF token not found');
        showNotification('Security token not found. Please refresh the page.', 'error');
        analyzeBtn.disabled = false;
        analyzeBtnText.textContent = 'Analyze with AI';
        analyzeIcon.classList.remove('hidden');
        analyzeSpinner.classList.add('hidden');
        return;
    }
    
    console.log('Sending analysis request for company:', company.name);
    
    // Send request to API
    fetch('/api/business/analyze-company', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            company_index: selectedCompanyIndex,
            company_data: companyData
        })
    })
    .then(response => {
        // Check if response is ok
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.error || `Server error: ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        // Reset button state
        analyzeBtn.disabled = false;
        analyzeBtnText.textContent = 'Analyze with AI';
        analyzeIcon.classList.remove('hidden');
        analyzeSpinner.classList.add('hidden');
        
        if (data.success && data.analysis) {
            // Include raw_response in analysis if available
            if (data.raw_response) {
                data.analysis.raw_response = data.raw_response;
            }
            
            // Show notice if it's a mock/automated analysis
            const analysisNotice = document.getElementById('analysisNotice');
            const analysisNoticeText = document.getElementById('analysisNoticeText');
            if (data.is_mock && analysisNotice && analysisNoticeText) {
                if (data.note) {
                    analysisNoticeText.textContent = data.note;
                } else {
                    analysisNoticeText.textContent = 'This analysis was generated using algorithmic evaluation based on company metrics.';
                }
                analysisNotice.classList.remove('hidden');
            } else if (analysisNotice) {
                analysisNotice.classList.add('hidden');
            }
            
            // Display results
            displayAIAnalysis(data.analysis);
            resultsDiv.classList.remove('hidden');
            const successMessage = data.is_mock ? 'Automated analysis completed successfully!' : 'AI analysis completed successfully!';
            showNotification(successMessage, 'success');
        } else {
            // Show error with details
            const errorText = data.error || 'Failed to analyze company';
            console.error('Analysis failed:', data);
            errorMessage.textContent = errorText;
            errorDiv.classList.remove('hidden');
            showNotification(errorText, 'error');
        }
    })
    .catch(error => {
        console.error('AI Analysis Error:', error);
        
        // Reset button state
        analyzeBtn.disabled = false;
        analyzeBtnText.textContent = 'Analyze with AI';
        analyzeIcon.classList.remove('hidden');
        analyzeSpinner.classList.add('hidden');
        
        // Show detailed error
        let errorText = 'An error occurred while analyzing the company. ';
        if (error.message) {
            errorText += error.message;
        } else {
            errorText += 'Please check your internet connection and try again.';
        }
        
        errorMessage.textContent = errorText;
        errorDiv.classList.remove('hidden');
        showNotification(errorText, 'error');
    });
}

// Chart instances for cleanup
let successRatingChartInstance = null;
let analysisBreakdownChartInstance = null;
let metricsBarChartInstance = null;

// Extract rating number from text
function extractRatingNumber(text) {
    if (!text) return 5;
    const match = text.match(/(\d+)\s*\/\s*10/i) || text.match(/rating[:\s]*(\d+)/i) || text.match(/(\d+)/);
    return match ? parseInt(match[1]) : 5;
}

// Count bullet points or items in text
function countItems(text) {
    if (!text) return 0;
    
    // Try to match bullet points (•, -, *)
    const bulletPattern = /^[-•*]\s/mg;
    let bulletMatches = text.match(bulletPattern);
    
    if (bulletMatches && bulletMatches.length > 0) {
        return bulletMatches.length;
    }
    
    // Try to match numbered lists
    const numberedPattern = /^\d+[\.\)]\s/mg;
    let numberedMatches = text.match(numberedPattern);
    
    if (numberedMatches && numberedMatches.length > 0) {
        return numberedMatches.length;
    }
    
    // Fallback: count lines that are substantial (more than 10 characters)
    const lines = text.split('\n').filter(line => {
        const trimmed = line.trim();
        return trimmed.length > 10 && !trimmed.match(/^#{1,6}\s/); // Exclude markdown headers
    });
    
    return Math.max(lines.length, 0);
}

// Display AI Analysis Results
function displayAIAnalysis(analysis) {
    // Destroy previous charts if they exist
    if (successRatingChartInstance) {
        successRatingChartInstance.destroy();
        successRatingChartInstance = null;
    }
    if (analysisBreakdownChartInstance) {
        analysisBreakdownChartInstance.destroy();
        analysisBreakdownChartInstance = null;
    }
    if (metricsBarChartInstance) {
        metricsBarChartInstance.destroy();
        metricsBarChartInstance = null;
    }
    
    // If we have raw_response and no parsed sections, use raw_response for all
    const rawResponse = analysis.raw_response || '';
    const hasParsedData = analysis.success_rating && analysis.success_rating !== rawResponse;
    
    // Extract rating and metrics for charts
    const rating = extractRatingNumber(analysis.success_rating || rawResponse);
    const strengthsCount = countItems(analysis.strengths || '');
    const opportunitiesCount = countItems(analysis.opportunities || '');
    const recommendationsCount = countItems(analysis.recommendations || '');
    
    // Update rating number display
    const ratingNumberDiv = document.getElementById('ratingNumber');
    if (ratingNumberDiv) {
        ratingNumberDiv.textContent = rating;
    }
    
    // Create Success Rating Gauge Chart
    createSuccessRatingChart(rating);
    
    // Create Analysis Breakdown Chart
    createAnalysisBreakdownChart(strengthsCount, opportunitiesCount, recommendationsCount);
    
    // Create Metrics Bar Chart
    createMetricsBarChart(rating, strengthsCount, opportunitiesCount, recommendationsCount);
    
    // Format and display Success Rating
    const successRatingDiv = document.getElementById('aiSuccessRating');
    if (successRatingDiv) {
        let content = '';
        if (hasParsedData && analysis.success_rating) {
            content = analysis.success_rating;
        } else if (rawResponse) {
            // Extract success rating from raw response if not parsed
            const ratingMatch = rawResponse.match(/\*\*Success Rating.*?\*\*:?\s*(.*?)(?=\*\*Strengths|\*\*Opportunities|$)/s);
            content = ratingMatch ? ratingMatch[1].trim() : rawResponse;
        } else {
            content = 'No rating available';
        }
        // Convert markdown-style formatting to HTML
        content = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        content = content.replace(/\n/g, '<br>');
        successRatingDiv.innerHTML = content;
    }
    
    // Format and display Strengths
    const strengthsDiv = document.getElementById('aiStrengths');
    if (strengthsDiv) {
        let content = '';
        if (hasParsedData && analysis.strengths) {
            content = analysis.strengths;
        } else if (rawResponse) {
            const strengthsMatch = rawResponse.match(/\*\*Strengths:\*\*\s*(.*?)(?=\*\*Opportunities|\*\*Recommendations|$)/s);
            content = strengthsMatch ? strengthsMatch[1].trim() : rawResponse;
        } else {
            content = 'No strengths identified';
        }
        content = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        content = content.replace(/\n/g, '<br>');
        content = content.replace(/^- /gm, '• ');
        strengthsDiv.innerHTML = content;
    }
    
    // Format and display Opportunities
    const opportunitiesDiv = document.getElementById('aiOpportunities');
    if (opportunitiesDiv) {
        let content = '';
        if (hasParsedData && analysis.opportunities) {
            content = analysis.opportunities;
        } else if (rawResponse) {
            const oppMatch = rawResponse.match(/\*\*Opportunities.*?\*\*:?\s*(.*?)(?=\*\*Recommendations|$)/s);
            content = oppMatch ? oppMatch[1].trim() : rawResponse;
        } else {
            content = 'No opportunities identified';
        }
        content = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        content = content.replace(/\n/g, '<br>');
        content = content.replace(/^- /gm, '• ');
        opportunitiesDiv.innerHTML = content;
    }
    
    // Format and display Recommendations
    const recommendationsDiv = document.getElementById('aiRecommendations');
    if (recommendationsDiv) {
        let content = '';
        if (hasParsedData && analysis.recommendations) {
            content = analysis.recommendations;
        } else if (rawResponse) {
            const recMatch = rawResponse.match(/\*\*Recommendations:\*\*\s*(.*?)$/s);
            content = recMatch ? recMatch[1].trim() : rawResponse;
        } else {
            content = 'No recommendations available';
        }
        content = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        content = content.replace(/\n/g, '<br>');
        content = content.replace(/^- /gm, '• ');
        recommendationsDiv.innerHTML = content;
    }
    
    // Scroll to results
    document.getElementById('aiAnalysisResults').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Create Success Rating Gauge Chart
function createSuccessRatingChart(rating) {
    const ctx = document.getElementById('successRatingChart');
    if (!ctx || typeof Chart === 'undefined') {
        console.warn('Chart.js not loaded or canvas element not found');
        return;
    }
    
    const maxRating = 10;
    const isDark = getTheme() === 'dark';
    
    // Determine color based on rating (lighter for light mode)
    let color;
    if (rating >= 8) color = isDark ? 'rgb(34, 197, 94)' : 'rgb(5, 150, 105)'; // green
    else if (rating >= 6) color = isDark ? 'rgb(234, 179, 8)' : 'rgb(202, 138, 4)'; // yellow
    else if (rating >= 4) color = isDark ? 'rgb(251, 146, 60)' : 'rgb(217, 119, 6)'; // orange
    else color = isDark ? 'rgb(239, 68, 68)' : 'rgb(220, 38, 38)'; // red
    
    successRatingChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [rating, maxRating - rating],
                backgroundColor: [color, isDark ? 'rgba(51, 65, 85, 0.3)' : 'rgba(226, 232, 240, 0.3)'],
                borderWidth: 0,
                cutout: '75%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: false
                }
            },
            rotation: -90,
            circumference: 180
        }
    });
}

// Create Analysis Breakdown Doughnut Chart
function createAnalysisBreakdownChart(strengths, opportunities, recommendations) {
    const ctx = document.getElementById('analysisBreakdownChart');
    if (!ctx || typeof Chart === 'undefined') {
        console.warn('Chart.js not loaded or canvas element not found');
        return;
    }
    
    const total = strengths + opportunities + recommendations || 1;
    const isDark = getTheme() === 'dark';
    const colors = getChartColors();
    
    analysisBreakdownChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Strengths', 'Opportunities', 'Recommendations'],
            datasets: [{
                data: [strengths, opportunities, recommendations],
                backgroundColor: [
                    isDark ? 'rgba(34, 197, 94, 0.8)' : 'rgba(5, 150, 105, 0.8)',   // green
                    isDark ? 'rgba(234, 179, 8, 0.8)' : 'rgba(202, 138, 4, 0.8)',   // yellow
                    isDark ? 'rgba(59, 130, 246, 0.8)' : 'rgba(37, 99, 235, 0.8)'   // blue
                ],
                borderColor: [
                    colors.green,
                    colors.yellow,
                    colors.blue
                ],
                borderWidth: 2.5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: isDark ? '#cbd5e1' : '#475569',
                        padding: 15,
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    backgroundColor: isDark ? 'rgba(15, 23, 42, 0.9)' : 'rgba(255, 255, 255, 0.95)',
                    titleColor: isDark ? '#e2e8f0' : '#1e293b',
                    bodyColor: isDark ? '#cbd5e1' : '#475569',
                    borderColor: isDark ? '#475569' : '#e2e8f0',
                    borderWidth: 1,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// Create Metrics Bar Chart
function createMetricsBarChart(rating, strengths, opportunities, recommendations) {
    const ctx = document.getElementById('metricsBarChart');
    if (!ctx || typeof Chart === 'undefined') {
        console.warn('Chart.js not loaded or canvas element not found');
        return;
    }
    
    // Normalize rating to scale with other metrics
    const normalizedRating = (rating / 10) * Math.max(strengths, opportunities, recommendations, 1) * 2;
    const isDark = getTheme() === 'dark';
    const colors = getChartColors();
    const options = getChartOptions();
    
    metricsBarChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Success Rating', 'Strengths', 'Opportunities', 'Recommendations'],
            datasets: [{
                label: 'Score',
                data: [normalizedRating, strengths, opportunities, recommendations],
                backgroundColor: [
                    isDark ? 'rgba(168, 85, 247, 0.8)' : 'rgba(124, 58, 237, 0.8)',  // purple for rating
                    isDark ? 'rgba(34, 197, 94, 0.8)' : 'rgba(5, 150, 105, 0.8)',   // green for strengths
                    isDark ? 'rgba(234, 179, 8, 0.8)' : 'rgba(202, 138, 4, 0.8)',   // yellow for opportunities
                    isDark ? 'rgba(59, 130, 246, 0.8)' : 'rgba(37, 99, 235, 0.8)'   // blue for recommendations
                ],
                borderColor: [
                    colors.purple,
                    colors.green,
                    colors.yellow,
                    colors.blue
                ],
                borderWidth: 2.5,
                borderRadius: 6
            }]
        },
        options: {
            ...options,
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                ...options.plugins,
                legend: {
                    display: false
                },
                tooltip: {
                    ...options.plugins.tooltip,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed.y;
                            if (label === 'Success Rating') {
                                return `Rating: ${rating}/10`;
                            }
                            return `${label}: ${Math.round(value)} items`;
                        }
                    }
                }
            },
            scales: {
                ...options.scales,
                y: {
                    ...options.scales.y,
                    beginAtZero: true,
                    ticks: {
                        ...options.scales.y.ticks,
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        ...options.scales.y.grid,
                        drawBorder: false
                    }
                },
                x: {
                    ...options.scales.x,
                    ticks: {
                        ...options.scales.x.ticks,
                        font: {
                            size: 11
                        }
                    },
                    grid: {
                        display: false,
                        drawBorder: false
                    }
                }
            }
        }
    });
}

// ============ Feedback Tab Functions ============

// Search Feedbacks
function searchFeedbacks(searchTerm) {
    const cards = document.querySelectorAll('.feedback-card');
    const term = searchTerm.toLowerCase().trim();
    let visibleCount = 0;
    
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(term)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    const emptyState = document.getElementById('emptyFeedbacks');
    if (emptyState) {
        if (visibleCount === 0 && term !== '') {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }
}

// Filter Feedbacks by Rating
function filterFeedbacks(rating) {
    const cards = document.querySelectorAll('.feedback-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const cardRating = card.getAttribute('data-rating');
        if (rating === 'all' || cardRating === rating) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    const emptyState = document.getElementById('emptyFeedbacks');
    if (emptyState) {
        if (visibleCount === 0 && rating !== 'all') {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }
}

// Filter Feedbacks by Verified Status
function filterFeedbacksByVerified(status) {
    const cards = document.querySelectorAll('.feedback-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const isVerified = card.getAttribute('data-verified') === 'true';
        if (status === 'all' || 
            (status === 'verified' && isVerified) || 
            (status === 'unverified' && !isVerified)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    const emptyState = document.getElementById('emptyFeedbacks');
    if (emptyState) {
        if (visibleCount === 0 && status !== 'all') {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }
}

// Open New Feedback Modal
function openNewFeedbackModal() {
    const modal = document.getElementById('newFeedbackModal');
    if (modal) {
        modal.classList.remove('hidden');
    } else {
        showNotification('Yeni feedback modalı tapılmadı. Zəhmət olmasa səhifəni yeniləyin.', 'error');
    }
}

function closeNewFeedbackModal() {
    const modal = document.getElementById('newFeedbackModal');
    if (modal) {
        modal.classList.add('hidden');
        const form = document.getElementById('feedbackForm');
        if (form) {
            form.reset();
            // Reset star rating
            const stars = document.querySelectorAll('#feedbackForm .star-rating button');
            stars.forEach(star => {
                star.classList.remove('text-yellow-400');
                star.classList.add('text-gray-300');
            });
            document.getElementById('selectedRating').value = '0';
        }
    }
}

// Star Rating Selection
function selectRating(rating) {
    document.getElementById('selectedRating').value = rating;
    const stars = document.querySelectorAll('#feedbackForm .star-rating button');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-300', 'dark:text-slate-600');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300', 'dark:text-slate-600');
        }
    });
}

async function saveFeedback() {
    const form = document.getElementById('feedbackForm');
    if (!form) {
        showNotification('Form tapılmadı', 'error');
        return;
    }
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    const rating = parseInt(document.getElementById('selectedRating').value) || 0;
    
    // Validation
    if (!data.announcement_id || !data.comment || rating === 0) {
        showNotification('Zəhmət olmasa bütün məcburi sahələri doldurun və reytinq seçin', 'error');
        return;
    }
    
    // Get announcement details to populate company and product
    const announcement = window.productAnnouncements?.find(a => a.id === data.announcement_id);
    
    // Generate feedback ID
    const date = new Date();
    const fbNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
    data.id = `#FB-${date.getFullYear()}-${fbNum}`;
    
    // Set defaults
    data.rating = rating;
    data.company = announcement?.company || 'Unknown Company';
    data.product = announcement?.product || 'Unknown Product';
    data.user = data.user_name || 'Anonymous';
    data.user_company = data.user_company || '';
    data.date = new Date().toLocaleDateString('az-AZ');
    data.verified = false;
    
    try {
        await apiCall('/api/business/feedbacks', 'POST', data);
        showNotification('Feedback uğurla əlavə edildi!', 'success');
        closeNewFeedbackModal();
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        showNotification(error.message || 'Xəta baş verdi', 'error');
    }
}

// View Feedback Details
function viewFeedbackDetails(feedbackId) {
    const modal = document.getElementById('feedbackDetailsModal');
    if (!modal) {
        showNotification(`Feedback detalları: ${feedbackId}`, 'info');
        return;
    }
    
    // In real app, fetch feedback details from server
    const feedback = window.feedbacks?.find(f => f.id === feedbackId);
    if (feedback) {
        document.getElementById('feedbackDetailId').textContent = feedback.id;
        document.getElementById('feedbackDetailUser').textContent = feedback.user;
        document.getElementById('feedbackDetailCompany').textContent = feedback.user_company;
        document.getElementById('feedbackDetailProduct').textContent = feedback.product;
        document.getElementById('feedbackDetailAnnouncementCompany').textContent = feedback.company;
        document.getElementById('feedbackDetailComment').textContent = feedback.comment;
        document.getElementById('feedbackDetailDate').textContent = feedback.date;
        document.getElementById('feedbackDetailRating').textContent = feedback.rating;
        
        // Update rating stars
        const stars = document.querySelectorAll('#feedbackDetailsModal .detail-rating .star');
        stars.forEach((star, index) => {
            if (index < feedback.rating) {
                star.classList.remove('text-gray-300', 'dark:text-slate-600');
                star.classList.add('text-yellow-400');
            } else {
                star.classList.remove('text-yellow-400');
                star.classList.add('text-gray-300', 'dark:text-slate-600');
            }
        });
        
        // Update verified badge
        const verifiedBadge = document.getElementById('feedbackDetailVerified');
        if (verifiedBadge) {
            if (feedback.verified) {
                verifiedBadge.classList.remove('hidden');
            } else {
                verifiedBadge.classList.add('hidden');
            }
        }
        
        // Update user initials
        const initials = (feedback.user || 'U').substring(0, 2).toUpperCase();
        document.getElementById('feedbackDetailInitials').textContent = initials;
    }
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeFeedbackDetailsModal() {
    const modal = document.getElementById('feedbackDetailsModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Edit Feedback
function editFeedback(feedbackId) {
    showNotification(`Feedback redaktə edilir: ${feedbackId}`, 'info');
    // In real app, open edit modal with feedback data
    openNewFeedbackModal();
    // In real app, you would fetch and populate the form
}

// Delete Feedback
async function deleteFeedback(feedbackId) {
    if (confirm('Bu feedback-i silmək istədiyinizə əminsiniz?')) {
        try {
            // Use the ID directly (can be string or numeric)
            await apiCall(`/api/business/feedbacks/${encodeURIComponent(feedbackId)}`, 'DELETE');
            showNotification(`Feedback ${feedbackId} silindi`, 'success');
            setTimeout(() => location.reload(), 1000);
        } catch (error) {
            showNotification(error.message || 'Xəta baş verdi', 'error');
        }
    }
}

// Verify Feedback
async function verifyFeedback(feedbackId) {
    if (confirm('Bu feedback-i təsdiqləmək istəyirsiniz?')) {
        try {
            // Get current feedback data
            const feedback = window.feedbacks?.find(f => f.id === feedbackId);
            if (!feedback) {
                throw new Error('Feedback tapılmadı');
            }
            
            // Update feedback to verified
            await apiCall(`/api/business/feedbacks/${encodeURIComponent(feedbackId)}`, 'PUT', {
                ...feedback,
                verified: true
            });
            showNotification(`Feedback ${feedbackId} təsdiqləndi`, 'success');
            setTimeout(() => location.reload(), 1000);
        } catch (error) {
            showNotification(error.message || 'Xəta baş verdi', 'error');
        }
    }
}

// Reply to Feedback
function replyToFeedback(feedbackId) {
    const modal = document.getElementById('feedbackReplyModal');
    if (modal) {
        document.getElementById('replyFeedbackId').value = feedbackId;
        modal.classList.remove('hidden');
    } else {
        showNotification('Cavab modalı tapılmadı', 'error');
    }
}

function closeFeedbackReplyModal() {
    const modal = document.getElementById('feedbackReplyModal');
    if (modal) {
        modal.classList.add('hidden');
        const form = document.getElementById('feedbackReplyForm');
        if (form) {
            form.reset();
        }
    }
}

function sendFeedbackReply() {
    const form = document.getElementById('feedbackReplyForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const reply = formData.get('reply');
    const feedbackId = formData.get('feedback_id');
    
    if (!reply || !reply.trim()) {
        showNotification('Zəhmət olmasa cavab yazın', 'error');
        return;
    }
    
    showNotification('Cavab göndərildi!', 'success');
    closeFeedbackReplyModal();
    console.log('Reply to feedback:', feedbackId, reply);
    // In real app, send reply to server
}

// Like Feedback
function likeFeedback(feedbackId) {
    showNotification('Feedback faydalı kimi qeyd edildi!', 'success');
    console.log('Liked feedback:', feedbackId);
    
    // Update like count in UI (simulated)
    const likeButton = document.querySelector(`[onclick*="likeFeedback('${feedbackId}')"]`);
    if (likeButton) {
        likeButton.classList.add('bg-green-500/20', 'text-green-400');
        likeButton.classList.remove('bg-gray-100', 'dark:bg-slate-800');
    }
    // In real app, send like to server
}

// Report Feedback
function reportFeedback(feedbackId) {
    if (confirm('Bu feedback-i şikayət etmək istəyirsiniz?')) {
        showNotification('Şikayət göndərildi. Təşəkkürlər!', 'info');
        console.log('Reported feedback:', feedbackId);
        // In real app, send report to server
    }
}

// ============ Tendensiya Tab Functions ============

// Search Announcements
function searchAnnouncements(searchTerm) {
    const cards = document.querySelectorAll('.announcement-card');
    const term = searchTerm.toLowerCase().trim();
    let visibleCount = 0;
    
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(term)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    const emptyState = document.getElementById('emptyAnnouncements');
    if (emptyState) {
        if (visibleCount === 0 && term !== '') {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }
}

// Filter Announcements by Category
function filterAnnouncements(category) {
    const cards = document.querySelectorAll('.announcement-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        if (category === 'all' || cardCategory === category) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    const emptyState = document.getElementById('emptyAnnouncements');
    if (emptyState) {
        if (visibleCount === 0 && category !== 'all') {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }
}

// Open New Announcement Modal
function openNewAnnouncementModal() {
    const modal = document.getElementById('newAnnouncementModal');
    if (modal) {
        modal.classList.remove('hidden');
    } else {
        showNotification('Yeni elan modalı tapılmadı. Zəhmət olmasa səhifəni yeniləyin.', 'error');
    }
}

function closeNewAnnouncementModal() {
    const modal = document.getElementById('newAnnouncementModal');
    if (modal) {
        modal.classList.add('hidden');
        const form = document.getElementById('announcementForm');
        if (form) {
            form.reset();
        }
    }
}

async function saveAnnouncement() {
    const form = document.getElementById('announcementForm');
    if (!form) {
        showNotification('Form tapılmadı', 'error');
        return;
    }
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validation
    if (!data.product || !data.description || !data.price || !data.category) {
        showNotification('Zəhmət olmasa bütün məcburi sahələri doldurun', 'error');
        return;
    }
    
    // Generate announcement ID if not provided
    if (!data.id) {
        const date = new Date();
        const annNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        data.id = `#ANN-${date.getFullYear()}-${annNum}`;
    }
    
    // Set defaults
    data.company = data.company || 'My Company';
    data.status = 'Active';
    data.statusColor = 'bg-green-500/20 text-green-400 border border-green-500/30';
    data.date = new Date().toLocaleDateString('az-AZ');
    data.views = 0;
    data.interests = 0;
    
    try {
        await apiCall('/api/business/product-announcements', 'POST', data);
        showNotification('Məhsul elanı uğurla əlavə edildi!', 'success');
        closeNewAnnouncementModal();
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        showNotification(error.message || 'Xəta baş verdi', 'error');
    }
}

// View Announcement Details
function viewAnnouncement(announcementId) {
    const modal = document.getElementById('announcementDetailsModal');
    if (!modal) {
        showNotification(`Elan detalları: ${announcementId}`, 'info');
        return;
    }
    
    // In real app, fetch announcement details from server
    // For now, we'll simulate with existing data
    const announcement = window.productAnnouncements?.find(a => a.id === announcementId);
    if (announcement) {
        document.getElementById('detailAnnouncementId').textContent = announcement.id;
        document.getElementById('detailCompany').textContent = announcement.company;
        document.getElementById('detailProduct').textContent = announcement.product;
        document.getElementById('detailDescription').textContent = announcement.description;
        document.getElementById('detailPrice').textContent = announcement.price;
        document.getElementById('detailCategory').textContent = announcement.category;
        document.getElementById('detailDate').textContent = announcement.date;
        document.getElementById('detailViews').textContent = announcement.views;
        document.getElementById('detailInterests').textContent = announcement.interests;
        document.getElementById('detailStatus').textContent = announcement.status;
        document.getElementById('detailStatus').className = `px-3 py-1 rounded-md text-xs ${announcement.statusColor}`;
        
        // Update company initials
        const initials = (announcement.company || 'CO').substring(0, 2).toUpperCase();
        document.getElementById('detailCompanyInitials').textContent = initials;
    }
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAnnouncementDetailsModal() {
    const modal = document.getElementById('announcementDetailsModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Edit Announcement
function editAnnouncement(announcementId) {
    showNotification(`Elan redaktə edilir: ${announcementId}`, 'info');
    // In real app, open edit modal with announcement data
    // For now, we'll open the new announcement modal and pre-fill it
    openNewAnnouncementModal();
    // In real app, you would fetch and populate the form
}

// Delete Announcement
async function deleteAnnouncement(announcementId) {
    if (confirm('Bu elanı silmək istədiyinizə əminsiniz?')) {
        try {
            // Use the ID directly (can be string or numeric)
            await apiCall(`/api/business/product-announcements/${encodeURIComponent(announcementId)}`, 'DELETE');
            showNotification(`Elan ${announcementId} silindi`, 'success');
            setTimeout(() => location.reload(), 1000);
        } catch (error) {
            showNotification(error.message || 'Xəta baş verdi', 'error');
        }
    }
}

// Share Announcement
function shareAnnouncement(announcementId) {
    const announcement = window.productAnnouncements?.find(a => a.id === announcementId);
    if (announcement && navigator.share) {
        navigator.share({
            title: announcement.product,
            text: announcement.description,
            url: window.location.href + '?announcement=' + announcementId
        }).then(() => {
            showNotification('Elan paylaşıldı!', 'success');
        }).catch(() => {
            // Fallback: copy to clipboard
            copyAnnouncementLink(announcementId);
        });
    } else {
        copyAnnouncementLink(announcementId);
    }
}

// Copy Announcement Link
function copyAnnouncementLink(announcementId) {
    const link = window.location.href + '?announcement=' + announcementId;
    navigator.clipboard.writeText(link).then(() => {
        showNotification('Link kopyalandı!', 'success');
    }).catch(() => {
        showNotification('Link kopyalana bilmədi', 'error');
    });
}

// Show Interest in Announcement
function showInterest(announcementId) {
    // Simulate interest action
    showNotification('Maraq göstərildi! Şirkət sizinlə əlaqə saxlayacaq.', 'success');
    
    // In real app, send interest to server
    console.log('Interest shown for announcement:', announcementId);
    
    // Update interest count in UI (simulated)
    const announcement = window.productAnnouncements?.find(a => a.id === announcementId);
    if (announcement) {
        // In real app, this would come from server response
        const interestElement = document.querySelector(`[data-announcement-id="${announcementId}"] .interest-count`);
        if (interestElement) {
            const currentCount = parseInt(interestElement.textContent) || 0;
            interestElement.textContent = currentCount + 1;
        }
    }
}

// ============ Request Tab Functions ============

// Open New Request Modal
function openNewRequestModal() {
    const modal = document.getElementById('newRequestModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeNewRequestModal() {
    const modal = document.getElementById('newRequestModal');
    if (modal) {
        modal.classList.add('hidden');
        document.getElementById('requestForm')?.reset();
    }
}

async function saveRequest() {
    const form = document.getElementById('requestForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validation
    if (!data.type || !data.requester || !data.description) {
        showNotification('Zəhmət olmasa bütün məcburi sahələri doldurun', 'error');
        return;
    }
    
    // Generate request ID
    const date = new Date();
    const reqNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
    data.request_id = `#REQ-${date.getFullYear()}-${reqNum}`;
    data.id = data.request_id;
    
    // Set defaults
    data.company = data.requester;
    data.message = data.description;
    data.status = 'Pending';
    data.statusColor = 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30';
    data.date = new Date().toLocaleDateString('az-AZ');
    data.priority = data.priority || 'medium';
    data.category = data.category || data.type;
    
    try {
        await apiCall('/api/business/requests', 'POST', data);
        showNotification('Partnership request sent successfully!', 'success');
        closeNewRequestModal();
        setTimeout(() => location.reload(), 1000);
    } catch (error) {
        showNotification(error.message || 'Xəta baş verdi', 'error');
    }
}

// Approve Request
async function approveRequest(requestId) {
    if (confirm('Approve this partnership request?')) {
        try {
            // Get current request data
            const request = window.requests?.find(r => r.id === requestId || r.request_id === requestId);
            if (!request || !request.id) {
                throw new Error('Request tapılmadı');
            }
            
            await apiCall(`/api/business/requests/${encodeURIComponent(request.id)}`, 'PUT', {
                ...request,
                status: 'Approved',
                statusColor: 'bg-green-500/20 text-green-400 border border-green-500/30'
            });
            showNotification(`Request ${requestId} approved successfully!`, 'success');
            setTimeout(() => location.reload(), 1000);
        } catch (error) {
            showNotification(error.message || 'Xəta baş verdi', 'error');
        }
    }
}

// Reject Request
async function rejectRequest(requestId) {
    if (confirm('Reject this partnership request?')) {
        try {
            // Get current request data
            const request = window.requests?.find(r => r.id === requestId || r.request_id === requestId);
            if (!request || !request.id) {
                throw new Error('Request tapılmadı');
            }
            
            await apiCall(`/api/business/requests/${encodeURIComponent(request.id)}`, 'PUT', {
                ...request,
                status: 'Rejected',
                statusColor: 'bg-red-500/20 text-red-400 border border-red-500/30'
            });
            showNotification(`Request ${requestId} rejected`, 'info');
            setTimeout(() => location.reload(), 1000);
        } catch (error) {
            showNotification(error.message || 'Xəta baş verdi', 'error');
        }
    }
}

// ============ Utility Functions ============

// Show Notification
function showNotification(message, type = 'info') {
    // Remove existing notification if any
    const existing = document.getElementById('notification');
    if (existing) {
        existing.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.id = 'notification';
    
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };
    
    notification.className = `fixed top-4 right-4 ${colors[type] || colors.info} text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-3 animate-slide-in`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Close Modal on Outside Click
function setupModalClose() {
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal-overlay')) {
            event.target.classList.add('hidden');
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    switchTab('overview');
    setupModalClose();

    // Add Enter key support for message input
    const messageInput = document.getElementById('messageInput');
    if (messageInput) {
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        // Auto-resize textarea (if we convert to textarea in future)
        messageInput.addEventListener('input', function() {
            // Character counter or other features can be added here
        });
    }
    
    // Add search functionality for orders
    const orderSearchInput = document.querySelector('#content-order input[placeholder="Search orders..."]');
    if (orderSearchInput) {
        orderSearchInput.addEventListener('input', function(e) {
            searchOrders(e.target.value);
        });
    }
    
    // Close search results when clicking outside
    document.addEventListener('click', function(event) {
        const searchInput = document.getElementById('aiCompanySearch');
        const resultsDiv = document.getElementById('aiCompanyResults');
        
        if (searchInput && resultsDiv && !searchInput.contains(event.target) && !resultsDiv.contains(event.target)) {
            resultsDiv.classList.add('hidden');
        }
    });
    
    // Add search functionality for B2B
    const b2bSearchInput = document.querySelector('#content-b2b input[placeholder*="Search"]');
    if (b2bSearchInput) {
        b2bSearchInput.addEventListener('input', function(e) {
            searchB2BCompanies(e.target.value);
        });
    }

    // Close modals on ESC key press
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const companyDetailsModal = document.getElementById('companyDetailsModal');
            if (companyDetailsModal && !companyDetailsModal.classList.contains('hidden')) {
                closeCompanyDetailsModal();
            }
            // Close other modals as needed
            closeAddB2BModal();
            closeNewOrderModal();
            closeAddProductModal();
            closeFilterSalesModal();
            closeChangePasswordModal();
            closeNewRequestModal();
            closeNewAnnouncementModal();
            closeNewFeedbackModal();
            closeAnnouncementDetailsModal();
            closeFeedbackDetailsModal();
            closeFeedbackReplyModal();
        }
    });
});

// Theme toggle functionality is now in theme.js
// If theme.js is not loaded, these functions will be available here as fallback

