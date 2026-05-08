<div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#formResetPassword{{ $id }}">
        <i class="fas fa-sync"></i>
    </button>

    <!-- Modal -->
    <div class="modal fade" id="formResetPassword{{ $id }}" tabindex="-1" aria-labelledby="formResetPasswordLabel" aria-hidden="true">
        <form action="{{ route('users.reset-password') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formResetPasswordLabel">Reset Password</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Password user yang direset maka password user menjadi default <strong>"1234567890"</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Reset</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                </div>
                </div>
            </div>
        </form>
    </div>
</div>