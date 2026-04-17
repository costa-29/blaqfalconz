<?php
// =============================================
// PAYMENT MODAL - THE BLAQ FALCONZ
// =============================================
?>

<!-- Payment Modal -->
<div id="payModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-credit-card text-warning me-2"></i>Complete Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <div class="bg-warning rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-download text-dark fs-1"></i>
                    </div>
                    <h6 class="text-muted mb-2">You are purchasing:</h6>
                    <h4 class="fw-bold text-warning" id="songLabel">Song Name</h4>
                </div>
                
                <div class="bg-secondary bg-opacity-25 rounded-3 p-4 mb-4">
                    <p class="small text-muted mb-2">Lipa Number (Vodacom)</p>
                    <h2 class="display-5 fw-bold text-warning"><?= LIPA_NUMBER ?></h2>
                    <p class="small text-muted mt-2"><?= SITE_NAME ?></p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted small">Amount to Pay</label>
                    <h3 class="fw-bold" id="modalPrice">0 TZS</h3>
                </div>
                
                <div class="alert alert-info small">
                    <i class="fas fa-info-circle me-2"></i>
                    After payment, send transaction receipt via WhatsApp or Email to receive download link.
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning" onclick="copyNumber()">
                    <i class="fas fa-copy me-2"></i>Copy Number
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function copyNumber() {
    const number = '<?= LIPA_NUMBER ?>';
    navigator.clipboard.writeText(number);
    alert('Number copied: ' + number);
}
</script>