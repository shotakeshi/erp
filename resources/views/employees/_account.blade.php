@php
    use \App\Enums\UserStatus;
    $user = $employee->user;
@endphp
<div class="btn-group mt-2" style="width: 112px">
    <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        {{ __('common.account.title') }} <i class="mdi mdi-chevron-down"></i>
    </button>
    <div class="dropdown-menu">
        @can('employees.edit')
            @if ( !$user?->activated_at && $user?->status === UserStatus::INACTIVE )
                <x-form.confirm-button
                        :action="route('employees.resend-activation', $employee)"
                        :title="__('common.messages.confirm_resend_activation')"
                        :text="__('common.messages.resend_activation_description')"
                        :confirm-text="__('common.button.resend')"
                        :cancel-text="__('common.button.cancel')"
                        icon="fas fa-envelope"
                        class="dropdown-item"
                        :label="__('common.account.resend_activation')"
                />
            @endif
            @if ( $user?->status === UserStatus::ACTIVE )
                <x-form.confirm-button
                        :action="route('employees.reset-password',['employee' => $employee])"
                        :title="__('common.messages.confirm_reset_password')"
                        :text="__('common.messages.reset_password_description')"
                        :confirm-text="__('common.button.reset_password')"
                        :cancel-text="__('common.button.cancel')"
                        :label="__('common.button.reset_password')"
                        icon="fas fa-key"
                        class="dropdown-item"
                />
            @endif
        @endcan
        @if (! $user?->is(auth()->user()))
            <div class="dropdown-divider"></div>
            @can('employees.edit')
                @php
                    $allowedStatuses = collect(UserStatus::cases())
                        ->filter(fn ($status) => $user?->status->canTransitionTo($status))
                        ->reject(fn ($status) => $status === UserStatus::ACTIVE && ! $user->activated_at)
                        ->map(fn ($status) => $status->value)
                        ->implode(',');
                @endphp
                <button
                    type="button"
                    class="dropdown-item"
                    data-toggle="modal"
                    data-target="#employee-status-modal"
                    data-action="{{ route('employees.status.update', $employee) }}"
                    data-employee-id="{{ $employee->getKey() }}"
                    data-employee="{{ $employee->full_name }}"
                    data-statuses="{{ $allowedStatuses }}"
                >
                    <i class="fas fa-exchange-alt" aria-hidden="true"></i>
                    {{ __('common.account.change_status') }}
                </button>
            @endcan
            @can('roles.edit')
                <button
                    type="button"
                    class="dropdown-item"
                    data-toggle="modal"
                    data-target="#employee-role-modal"
                    data-action="{{ route('employees.role.update', $employee) }}"
                    data-employee-id="{{ $employee->getKey() }}"
                    data-employee="{{ $employee->full_name }}"
                    data-role="{{ $user->roles->first()?->name }}"
                >
                    <i class="fas fa-user-shield" aria-hidden="true"></i>
                    {{ __('site.roles.assign') }}
                </button>
            @endcan
        @endif
    </div>
</div><!-- /btn-group -->