<div class="modal fade" id="feedbackSuccessModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-center border-0 shadow" style="border-radius: 1rem;">
            <div class="modal-body p-4">
                <div class="mb-3">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px;">
                        <i class="fas fa-check fa-3x text-white"></i>
                    </div>
                </div>
                <h4 class="font-weight-bold text-dark">SUCCESS</h4>
                <p class="text-muted">{{ session('success') }}</p>
                <button type="button" class="btn btn-success px-4 mt-2" data-dismiss="modal">CONTINUE</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL ERROR -->
<div class="modal fade" id="feedbackErrorModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-center border-0 shadow" style="border-radius: 1rem;">
            <div class="modal-body p-4">
                <div class="mb-3">
                    <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px;">
                        <i class="fas fa-times fa-3x text-white"></i>
                    </div>
                </div>
                <h4 class="font-weight-bold text-dark">ERROR</h4>
                <p class="text-muted">
                    {{ $errors->first('current_password') ?? 'Terjadi kesalahan input. Periksa kembali.' }}
                </p>
                <button type="button" class="btn btn-danger px-4 mt-2" data-dismiss="modal">AGAIN</button>
            </div>
        </div>
    </div>
</div>
@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            @if (session('success'))
                $('#feedbackSuccessModal').modal('show');
            @endif

            @if ($errors->has('current_password'))
                $('#feedbackErrorModal').modal('show');
            @endif
        });
    </script>
@endsection
