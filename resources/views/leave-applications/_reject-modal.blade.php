@php
    $rejectHasErrors = $errors->has('rejection_reason') && old('reject_leave_application_id');
@endphp

<div
    id="reject-leave-modal"
    class="modal fade"
    tabindex="-1"
    role="dialog"
    data-reopen="{{ $rejectHasErrors }}"
    aria-labelledby="reject-leave-modal-title"
    aria-hidden="true"
>
    <div class="modal-dialog" role="document">
        <form
            class="modal-content"
            action="{{ $rejectHasErrors ? route('leave-applications.reject', old('reject_leave_application_id')) : '' }}"
            method="POST"
        >
            @csrf
            @method('PATCH')
            <input type="hidden" name="reject_leave_application_id" value="{{ old('reject_leave_application_id') }}">
            <div class="modal-header">
                <div>
                    <h5 id="reject-leave-modal-title" class="modal-title">
                        {{ __('site.leave_applications.reject_title') }}
                    </h5>
                    <p class="text-muted mb-0" data-reject-employee>{{ old('reject_employee') }}</p>
                    <input type="hidden" name="reject_employee" value="{{ old('reject_employee') }}">
                </div>
                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="{{ __('common.button.cancel') }}"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <x-form.textarea
                    name="rejection_reason"
                    :label="__('site.leave_applications.rejection_reason')"
                    :placeholder="__('site.leave_applications.rejection_reason_eg')"
                    rows="4"
                    required
                />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-gray" data-dismiss="modal">
                    {{ __('common.button.cancel') }}
                </button>
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-times mr-1" aria-hidden="true"></i> {{ __('site.leave_applications.reject') }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        $(function () {
            const $rejectModal = $('#reject-leave-modal');
            $rejectModal.on('show.bs.modal', function (event) {
                const $trigger = $(event.relatedTarget);

                if (! $trigger.length) {
                    return;
                }

                $rejectModal.find('form').attr('action', $trigger.data('action'));
                $rejectModal.find('[name="reject_leave_application_id"]').val($trigger.data('leave-application-id'));
                $rejectModal.find('[name="reject_employee"]').val($trigger.data('employee'));
                $rejectModal.find('[data-reject-employee]').text($trigger.data('employee'));
                $rejectModal.find('[name="rejection_reason"]').val('').removeClass('is-invalid');
            });

            if ($rejectModal.data('reopen') === true) {
                $rejectModal.modal('show');
            }
        });
    </script>
@endpush
