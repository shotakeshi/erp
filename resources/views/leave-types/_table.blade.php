<div class="table-responsive">
    <table class="table mb-0 table-centered table-hover">
        <thead class="bg-light">
            <tr>
                <th class="w-50">{{ __('site.leave_types.title') }}</th>
                <th class="text-nowrap">{{ __('site.leave_types.days_per_year') }}</th>
                <th class="text-nowrap">{{ __('site.leave_types.payment_type') }}</th>
                <th>{{ __('site.leave_types.status') }}</th>
                <th class="text-center"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaveTypes as $leaveType)
                <tr>
                    <td>
                        <div class="media">
                            <span class="avatar-box thumb-md align-self-center mr-3">
                                <span class="avatar-title rounded bg-soft-primary">
                                    <span>{{ $leaveType->code }}</span>
                                </span>
                            </span>
                            <div class="media-body align-self-center">
                                <h6 class="mt-0 mb-1">{{ $leaveType->name }}</h6>
                                <p class="text-muted font-12 mb-1">{{ $leaveType->description ?? '-' }}</p>
                                @if($leaveType->allow_half_day)
                                    <span class="badge badge-soft-pink">{{ __('site.leave_types.half_day') }}</span>
                                @endif
                                @if($leaveType->deduct_from_balance)
                                    <span class="badge badge-soft-warning">{{ __('site.leave_types.deduct') }}</span>
                                @endif
                                @if($leaveType->is_carry_forward)
                                    <span class="badge badge-soft-purple">
                                        {{ __('site.leave_types.carry_forward_max', ['days' => (float) $leaveType->max_carry_forward]) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="text-nowrap">
                        @if($leaveType->max_days_per_year === null)
                            <span class="text-muted">{{ __('site.leave_types.unlimited') }}</span>
                        @else
                            <span class="font-weight-semibold">{{ (float) $leaveType->max_days_per_year }}</span>
                            {{ __('site.leave_types.days') }}
                        @endif
                    </td>
                    <td>
                        @if($leaveType->is_paid)
                            <span class="badge badge-soft-success">{{ __('site.leave_types.paid') }}</span>
                        @else
                            <span class="badge badge-soft-danger">{{ __('site.leave_types.unpaid') }}</span>
                        @endif
                    </td>
                    <td>
                        @if($leaveType->is_active)
                            <span class="badge badge-pill badge-success px-2">
                                <i class="ti ti-unlock" aria-hidden="true"></i>
                                {{ __('site.leave_types.active') }}
                            </span>
                        @else
                            <span class="badge badge-pill badge-danger px-2">
                                <i class="ti ti-close" aria-hidden="true"></i>
                                {{ __('site.leave_types.inactive') }}
                            </span>
                        @endif
                    </td>
                    <td class="text-center text-nowrap">
                        @can('leave_types.edit')
                            <a
                                style="width: 34px; height: 34px"
                                href="{{ route('leave-types.edit', $leaveType) }}"
                                class="btn btn-sm btn-outline-warning"
                                aria-label="{{ __('common.button.edit') }}"
                                title="{{ __('common.button.edit') }}"
                            >
                                <i class="fas fa-edit" aria-hidden="true"></i>
                            </a>
                        @endcan
                        @can('leave_types.delete')
                            <x-form.delete-button :action="route('leave-types.destroy', $leaveType)" />
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">{{ __('site.leave_types.empty') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
