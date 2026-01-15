@extends('layouts.login.main')
@section('title', 'Checkout')
@section('content')
    <div class="auth-page-wrapper pt-5">
        <div class="auth-page-content">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <div class="card mt-4">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-lg-6 border-end">
                                        <h5 class="mb-3">Order Summary</h5>
                                        <div class="d-flex justify-content-between">
                                            <span>Amount Due</span>
                                            <strong>$ <span id="amount-due" data-amount="{{ number_format($amountDue, 2, '.', '') }}">{{ number_format($amountDue, 2) }}</span> USD</strong>
                                        </div>
                                        <hr>
                                        <p class="text-muted">
                                            You will be charged in USD only.
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <h5 class="mb-3">Card Details</h5>
                                        <form id="payment-form">
                                            <div id="payment-element"></div>
                                            <button id="submit" class="btn btn-success mt-3" type="submit">
                                                Pay ${{ number_format($amountDue, 2) }}
                                            </button>
                                            <div id="error-message" class="text-danger mt-2" role="alert" style="display:none;"></div>
                                        </form>
                                    </div>
                                </div>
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

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe("{{ $publishableKey }}");
        const locale = "{{ app()->getLocale() }}";
        const amountDue = parseFloat(document.getElementById('amount-due').dataset.amount || '0');

        let elements, paymentElement;

        async function initialize() {
            const { client_secret } = await fetch(`/${locale}/elements/create-intent`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ amount_due: amountDue })
            }).then(r => r.json());

            elements = stripe.elements({ clientSecret: client_secret });
            paymentElement = elements.create('payment');
            paymentElement.mount('#payment-element');
        }

        async function handleSubmit(e) {
            e.preventDefault();
            const { error } = await stripe.confirmPayment({
                elements,
                confirmParams: {
                    return_url: window.location.origin + `/${locale}/success`,
                }
            });
            if (error) {
                const errorMessage = document.getElementById('error-message');
                errorMessage.style.display = 'block';
                errorMessage.textContent = error.message || 'Payment failed. Please try again.';
            }
        }

        document.addEventListener('DOMContentLoaded', initialize);
        document.getElementById('payment-form').addEventListener('submit', handleSubmit);
    </script>
@endsection

