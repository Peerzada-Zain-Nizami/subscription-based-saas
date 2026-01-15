@extends('layouts.login.main')
@section('title', 'Payment Success')
@section('content')
    <div class="auth-page-wrapper pt-5">
        <div class="auth-page-content">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">
                            <div class="card-body p-4">
                                <h4 class="mb-3">Payment</h4>
                                <p class="text-muted">Processing...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="paymentSuccessModal" tabindex="-1" aria-labelledby="paymentSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentSuccessModalLabel">Success</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Payment succeeded. You will be redirected to login.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            try {
                var modalEl = document.getElementById('paymentSuccessModal');
                if (modalEl && window.bootstrap && bootstrap.Modal) {
                    var modal = new bootstrap.Modal(modalEl);
                    var onHidden = function() {
                        modalEl.removeEventListener('hidden.bs.modal', onHidden);
                        window.location.href = "{{ route('login', ['locale' => app()->getLocale()]) }}";
                    };
                    modalEl.addEventListener('hidden.bs.modal', onHidden);
                    modal.show();
                } else {
                    alert('Payment succeeded. Redirecting to login.');
                    window.location.href = "{{ route('login', ['locale' => app()->getLocale()]) }}";
                }
            } catch (_) {
                alert('Payment succeeded. Redirecting to login.');
                window.location.href = "{{ route('login', ['locale' => app()->getLocale()]) }}";
            }
        });
    </script>
@endsection

