@php
    $employeeId = $employee?->getKey() ?? old('role_employee_id');
    $employeeName = $employee?->full_name ?? old('role_employee_name');
@endphp

<div
    id="employee-role-modal"
    class="modal fade"
    tabindex="-1"
    role="dialog"
    data-reopen="@json($errors->has('role') && $employeeId)"
    aria-labelledby="employee-role-modal-title"
    aria-hidden="true"
>
    <div class="modal-dialog" role="document">
        <form
            class="modal-content"
            action="{{ $employeeId ? route('employees.role.update', $employeeId) : '' }}"
            method="POST"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="role_employee_id" value="{{ $employeeId }}">
            <input type="hidden" name="role_employee_name" value="{{ $employeeName }}">
            <div class="modal-header">
                <div>
                    <h5 id="employee-role-modal-title" class="modal-title">{{ __('site.roles.assign') }}</h5>
                    <p class="text-muted mb-0" data-employee-name>{{ $employeeName }}</p>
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
                    name="role"
                    :label="__('site.roles.role')"
                    :options="$roles"
                    option-value="name"
                    option-label="name"
                    :selected="$currentRole"
                    :required="$currentRole !== null"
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
            const $roleModal = $('#employee-role-modal');

            $roleModal.on('show.bs.modal', function (event) {
                const $trigger = $(event.relatedTarget);

                if (! $trigger.length || ! $trigger.attr('data-action')) {
                    return;
                }

                $roleModal.find('form').attr('action', $trigger.attr('data-action'));
                $roleModal.find('[name="role_employee_id"]').val($trigger.attr('data-employee-id'));
                $roleModal.find('[name="role_employee_name"]').val($trigger.attr('data-employee'));
                $roleModal.find('[data-employee-name]').text($trigger.attr('data-employee'));
                $roleModal.find('[name="role"]').val($trigger.attr('data-role') || '').removeClass('is-invalid');
            });

            if ($roleModal.data('reopen') === true) {
                $roleModal.modal('show');
            }
        });
    </script>
@endpush
