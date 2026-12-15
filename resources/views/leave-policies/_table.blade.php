<div class="table-responsive">
    <table class="table mb-0 table-centered table-hover">
        <thead class="bg-light">
            <tr>
                <th class="w-50">{{ __('site.leave_policies.title') }}</th>
                <th class="text-nowrap">{{ __('site.leave_policies.accrual') }}</th>
                <th class="text-nowrap">{{ __('site.leave_policies.effective_period') }}</th>
                <th class="text-center"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($leavePolicies as $leavePolicy)
                <tr>
                    <td>
                        <div class="media">
                            <span class="avatar-box thumb-md align-self-center mr-3">
                                <span class="avatar-title rounded bg-soft-primary">
                                    <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                                </span>
                            </span>
                            <div class="media-body align-self-center">
                                <h6 class="mt-0 mb-1">{{ $leavePolicy->name }}</h6>
                                <p class="text-muted font-12 mb-1">{{ $leavePolicy->description ?? '-' }}</p>
                                <span class="badge badge-soft-primary">{{ $leavePolicy->leaveType->name }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="text-nowrap">
                        @if($leavePolicy->is_accrual_enabled)
                            <span class="font-weight-semibold">{{ (float) $leavePolicy->accrual_days }}</span>
                            {{ __('site.leave_policies.days') }}
                            <span class="d-block text-muted font-12">
                                {{ $leavePolicy->accrual_frequency?->label() ?? '-' }}
                            </span>
                        @else
                            <span class="badge badge-soft-secondary">{{ __('site.leave_policies.accrual_disabled') }}</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        {{ $leavePolicy->effective_from->format('d/m/Y') }}
                        – {{ $leavePolicy->effective_to?->format('d/m/Y') ?? '-' }}
                    </td>
                    <td class="text-center text-nowrap">
                        @can('leave_policies.edit')
                            <a
                                style="width: 34px; height: 34px"
                                href="{{ route('leave-policies.edit', $leavePolicy) }}"
                                class="btn btn-sm btn-outline-warning"
                                aria-label="{{ __('common.button.edit') }}"
                                title="{{ __('common.button.edit') }}"
                            >
                                <i class="fas fa-edit" aria-hidden="true"></i>
                            </a>
                        @endcan
                        @can('leave_policies.delete')
                            <x-form.delete-button :action="route('leave-policies.destroy', $leavePolicy)" />
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">{{ __('site.leave_policies.empty') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
