<div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center">
    <p class="text-sm font-semibold text-slate-700">Need a copy of your appointment slip?</p>
    <p class="text-xs text-slate-500 mb-3">Send the appointment receipt and QR link to your email.</p>

    <form id="sendReceiptForm" action="{{ route('patient.appointments.send-receipt', $appointment->id) }}" method="POST">
        @csrf
        <button id="sendReceiptBtn" type="button"
                class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-60">
            Send receipt to email
        </button>
    </form>

    <p id="sendReceiptMessage" class="mt-3 text-sm text-slate-500"></p>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('sendReceiptForm');
        const button = document.getElementById('sendReceiptBtn');
        const message = document.getElementById('sendReceiptMessage');

        if (!form || !button || !message) {
            return;
        }

        button.addEventListener('click', async function () {
            if (button.disabled) return;

            button.disabled = true;
            button.textContent = 'Sending...';
            message.textContent = '';

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });

                const payload = await response.json().catch(() => ({}));

                if (response.ok) {
                    message.textContent = payload.message || 'Receipt email sent successfully.';
                    message.className = 'mt-3 text-sm text-emerald-700';
                } else {
                    message.textContent = payload.message || 'Unable to send receipt. Please try again.';
                    message.className = 'mt-3 text-sm text-red-700';
                }
            } catch (error) {
                message.textContent = 'Unable to send receipt. Check your connection or refresh the page.';
                message.className = 'mt-3 text-sm text-red-700';
            } finally {
                button.disabled = false;
                button.textContent = 'Send receipt to email';
            }
        });
    });
</script>
