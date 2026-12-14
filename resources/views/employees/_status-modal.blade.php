@php
    $statusHasErrors = $errors->has('status') && old('status_employee_id');
@endphp

<div
    id="employee-status-modal"
    class="modal fade"
    tabindex="-1"
    role="dialog"
    data-reopen="@json((bool) $statusHasErrors)"
    aria-labelledby="employee-status-modal-title"
    aria-hidden="true"
>
    <div class="modal-dialog" role="document">
        <form
            class="modal-content"
            action="{{ $statusHasErrors ? route('employees.status.update', old('status_employee_id')) : '' }}"
            method="POST"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="status_employee_id" value="{{ old('status_employee_id') }}">
            <input type="hidden" name="status_employee" value="{{ old('status_employee') }}">
            <input type="hidden" name="status_allowed" value="{{ old('status_allowed') }}">
            <div class="modal-header">
                <div>
                    <h5 id="employee-status-modal-title" class="modal-title">{{ __('common.account.change_status') }}</h5>
                    <p class="text-muted mb-0" data-status-employee>{{ old('status_employee') }}</p>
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
                <x-form.select
                    name="status"
                    id="employee-status"
                    :label="__('site.employees.employee_status')"
                    :options="\App\Enums\UserStatus::options()"
                    option-value="value"
                    option-label="label"
                    :required="true"
                />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-gray" data-dismiss="modal">
                    {{ __('common.button.cancel') }}
                </button>
                <button type="submit" class="btn btn-outline-primary">
                    <i class="fas fa-save mr-1" aria-hidden="true"></i> {{ __('common.button.save') }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        $(function () {
            const $statusModal = $('#employee-status-modal');
            const $statusSelect = $statusModal.find('[name="status"]');

            function statusOptions(allowedStatuses) {
                $statusSelect.find('option').each(function () {
                    const isAllowed = allowedStatuses.includes(this.value);

                    $(this).prop('hidden', ! isAllowed).prop('disabled', ! isAllowed);
                });

                if (! allowedStatuses.includes($statusSelect.val())) {
                    $statusSelect.val(allowedStatuses[0] || '');
                }
            }

            function parseStatuses(value) {
                return (value || '').split(',').filter(Boolean);
            }

            $statusModal.on('show.bs.modal', function (event) {
                const $trigger = $(event.relatedTarget);

                if (! $trigger.length) {
                    return;
                }

                $statusModal.find('form').attr('action', $trigger.attr('data-action'));
                $statusModal.find('[name="status_employee_id"]').val($trigger.attr('data-employee-id'));
                $statusModal.find('[name="status_employee"]').val($trigger.attr('data-employee'));
                $statusModal.find('[name="status_allowed"]').val($trigger.attr('data-statuses'));
                $statusModal.find('[data-status-employee]').text($trigger.attr('data-employee'));
                $statusSelect.removeClass('is-invalid');
                statusOptions(parseStatuses($trigger.attr('data-statuses')));
            });

            if ($statusModal.data('reopen') === true) {
                statusOptions(parseStatuses($statusModal.find('[name="status_allowed"]').val()));
                $statusModal.modal('show');
            }
        });
    </script>
@endpush
