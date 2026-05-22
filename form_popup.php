<!-- Get Quote Modal -->
<div id="quoteModal" class="q-modal">
    <div class="q-modal-content">
        <div class="q-modal-header">
            <h3>Get in Touch</h3>
            <span class="q-close-btn" onclick="closeQuoteModal()">&times;</span>
        </div>
        <div class="q-modal-body">
            <p class="q-subtext">Fill out the form below and we'll get back to you shortly.</p>
            <form id="quoteForm" action="send_mail.php" method="POST">
                <div class="q-form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" placeholder="Name" required>
                </div>
                <div class="q-form-row">
                    <div class="q-form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="q-form-group">
                        <label>Phone Number *</label>
                        <div class="q-input-group">
                            <span class="q-input-prefix">+91</span>
                            <input type="tel" name="phone" placeholder="Phone" required pattern="[0-9]{10}" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10)">
                        </div>
                    </div>
                </div>
                <div class="q-form-row">
                    <div class="q-form-group">
                        <label>Product Name *</label>
                        <input type="text" name="product" placeholder="Product" required>
                    </div>
                    <div class="q-form-group">
                        <label>Quantity (in numbers) *</label>
                        <input type="number" name="quantity" placeholder="Quantity" required min="1" step="1" oninput="if(this.value < 1 && this.value !== '') this.value = ''">
                    </div>
                </div>
                <div class="q-form-group">
                    <label>Your Messages(Address) </label>
                    <textarea name="message" placeholder="Message" rows="4"></textarea>
                </div>
                <input type="hidden" name="subject" value="Quote Request from Website">
                <div class="q-form-submit">
                    <button type="submit" id="quoteSubmitBtn">SUBMIT</button>
                </div>
                <div id="quoteFormStatus" class="q-form-status"></div>
            </form>
        </div>
    </div>
</div>

<script>
function openQuoteModal(productName = '') {
    const modal = document.getElementById('quoteModal');
    if (modal) {
        modal.classList.add('active');
        const productInput = modal.querySelector('input[name="product"]');
        if (productInput) {
            productInput.value = productName;
        }
        document.body.style.overflow = 'hidden';
    }
}

function closeQuoteModal() {
    document.getElementById('quoteModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Close on outside click
window.onclick = function(event) {
    let modal = document.getElementById('quoteModal');
    if (event.target == modal) {
        closeQuoteModal();
    }
}

// AJAX Form Submission
document.getElementById('quoteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = document.getElementById('quoteSubmitBtn');
    const statusDiv = document.getElementById('quoteFormStatus');
    const formData = new FormData(form);
    
    submitBtn.disabled = true;
    submitBtn.innerText = 'SENDING...';
    statusDiv.className = 'q-form-status';
    statusDiv.innerText = '';

    fetch('send_mail.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            statusDiv.classList.add('success');
            statusDiv.innerText = data.message;
            form.reset();
            setTimeout(closeQuoteModal, 2000);
        } else {
            statusDiv.classList.add('error');
            statusDiv.innerText = data.message || 'Something went wrong. Please try again.';
        }
    })
    .catch(error => {
        statusDiv.classList.add('error');
        statusDiv.innerText = 'Network error. Please check your connection.';
        console.error('Error:', error);
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerText = 'SUBMIT';
    });
});
</script>
