<div style="margin-bottom: 1rem;">
    <a href="/dashboard/messages" style="color: var(--text-muted); text-decoration: none;">&larr; Back to Inbox</a>
</div>

<div class="glass-card" style="padding: 0; display: flex; flex-direction: column; height: 70vh;">
    <!-- Chat Header -->
    <div style="padding: 1.5rem; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; gap: 1rem; background: rgba(0,0,0,0.2); border-radius: 12px 12px 0 0;">
        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: bold; color: white;">
            <?= strtoupper(substr($conversation['other_username'], 0, 1)) ?>
        </div>
        <div>
            <h3 style="margin: 0; font-size: 1.1rem;"><?= e($conversation['other_name'] ?: $conversation['other_username']) ?></h3>
            <div style="font-size: 0.8rem; color: var(--text-muted);">@<?= e($conversation['other_username']) ?></div>
        </div>
    </div>

    <!-- Chat Messages Area -->
    <div id="chatMessages" style="flex: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1rem;">
        <?php $lastMsgId = 0; ?>
        <?php foreach ($messages as $msg): ?>
            <?php 
                $isMine = $msg['sender_id'] == $currentUser['id'];
                $lastMsgId = max($lastMsgId, $msg['id']); 
            ?>
            <div style="display: flex; flex-direction: column; align-items: <?= $isMine ? 'flex-end' : 'flex-start' ?>;">
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem; padding: 0 0.5rem;">
                    <?= $isMine ? 'You' : e($msg['full_name'] ?: $msg['username']) ?> &middot; <?= timeAgo($msg['created_at']) ?>
                </div>
                <div style="max-width: 70%; padding: 0.75rem 1rem; border-radius: <?= $isMine ? '16px 16px 4px 16px' : '16px 16px 16px 4px' ?>; background: <?= $isMine ? 'var(--primary)' : 'rgba(255,255,255,0.1)' ?>; color: <?= $isMine ? 'white' : 'var(--text-main)' ?>; line-height: 1.5; word-wrap: break-word;">
                    <?= nl2br(e($msg['body'])) ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($messages)): ?>
            <div style="text-align: center; color: var(--text-muted); margin-top: 2rem;">
                This is the beginning of your conversation. Say hi!
            </div>
        <?php endif; ?>
    </div>

    <!-- Chat Input Area -->
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--glass-border); background: rgba(0,0,0,0.2); border-radius: 0 0 12px 12px;">
        <form id="chatForm" action="/dashboard/messages/<?= $conversation['id'] ?>" method="POST" style="display: flex; gap: 1rem; margin: 0;">
            <?= csrf_field() ?>
            <input type="text" name="body" id="chatInput" class="form-control" placeholder="Type a message..." required autocomplete="off" style="border-radius: 24px; padding: 0.75rem 1.25rem;">
            <button type="submit" class="btn btn-primary" style="border-radius: 50%; width: 45px; height: 45px; padding: 0; flex-shrink: 0;">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('chatMessages');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    let lastMsgId = <?= $lastMsgId ?>;
    let isPolling = false;

    // Scroll to bottom on load
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    scrollToBottom();

    // AJAX Form Submit
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const body = chatInput.value.trim();
        if (!body) return;

        const formData = new FormData(chatForm);
        
        fetch(chatForm.action, {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                chatInput.value = '';
                pollMessages(); // Immediately poll to get the new message
            }
        })
        .catch(console.error);
    });

    // Poll for new messages every 3 seconds
    function pollMessages() {
        if (isPolling) return;
        isPolling = true;

        fetch(`/api/messages/<?= $conversation['id'] ?>/poll?after=${lastMsgId}`)
            .then(res => res.json())
            .then(data => {
                if (data.messages && data.messages.length > 0) {
                    let wasAtBottom = (chatMessages.scrollHeight - chatMessages.scrollTop) <= chatMessages.clientHeight + 50;

                    data.messages.forEach(msg => {
                        lastMsgId = Math.max(lastMsgId, msg.id);
                        const align = msg.is_mine ? 'flex-end' : 'flex-start';
                        const author = msg.is_mine ? 'You' : msg.full_name || msg.username;
                        const radius = msg.is_mine ? '16px 16px 4px 16px' : '16px 16px 16px 4px';
                        const bg = msg.is_mine ? 'var(--primary)' : 'rgba(255,255,255,0.1)';
                        const color = msg.is_mine ? 'white' : 'var(--text-main)';

                        const div = document.createElement('div');
                        div.style = `display: flex; flex-direction: column; align-items: ${align}; margin-bottom: 1rem;`;
                        div.innerHTML = `
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.25rem; padding: 0 0.5rem;">
                                ${author} &middot; ${msg.time}
                            </div>
                            <div style="max-width: 70%; padding: 0.75rem 1rem; border-radius: ${radius}; background: ${bg}; color: ${color}; line-height: 1.5; word-wrap: break-word;">
                                ${msg.body.replace(/\n/g, '<br>')}
                            </div>
                        `;
                        chatMessages.appendChild(div);
                    });

                    if (wasAtBottom) scrollToBottom();
                }
            })
            .catch(console.error)
            .finally(() => { isPolling = false; });
    }

    setInterval(pollMessages, 3000);
});
</script>
