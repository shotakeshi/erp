<div
    id="employee-role-modal"
    class="modal fade"
    tabindex="-1"
    role="dialog"
    data-reopen="@json($errors->has('role'))"
    aria-labelledby="employee-role-modal-title"
    aria-hidden="true"
>
    <div class="modal-dialog" role="document">
        <form class="modal-content" action="{{ route('employees.role.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <div>
                    <h5 id="employee-role-modal-title" class="modal-title">{{ __('site.roles.assign') }}</h5>
                    <p class="text-muted mb-0">{{ $employee->full_name }}</p>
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

            if ($roleModal.data('reopen') === true) {
                $roleModal.modal('show');
            }
        });
    </script>
@endpush
