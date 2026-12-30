@use('App\Enums\LeaveSourceType')

<div class="card">
    <div class="card-header">
        {{ __('site.leave_balances.history') }} {{ $year }}
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0 table-centered table-stack-sm">
                <thead class="bg-light">
                    <tr>
                        <th class="text-nowrap">{{ __('site.leave_balances.created_at') }}</th>
                        <th class="text-nowrap">{{ __('site.leave_balances.leave_type') }}</th>
                        <th class="text-nowrap">{{ __('site.leave_balances.transaction_type') }}</th>
                        <th class="text-nowrap text-right">{{ __('site.leave_balances.days') }}</th>
                        <th>{{ __('site.leave_balances.note') }}</th>
                        <th class="text-nowrap">{{ __('site.leave_balances.created_by') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        @php($days = (float) $transaction->days)
                        <tr>
                            <td class="text-nowrap">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-nowrap" data-label="{{ __('site.leave_balances.leave_type') }}">{{ $transaction->leaveType->name }}</td>
                            <td class="text-nowrap" data-label="{{ __('site.leave_balances.transaction_type') }}">
                                <span class="{{ $transaction->transaction_type->badgeClass() }}">
                                    {{ $transaction->transaction_type->label() }}
                                </span>
                                @if($transaction->application && $transaction->source_type === LeaveSourceType::CARRY_FORWARD)
                                    <span class="badge badge-soft-info">{{ __('site.leave_balances.carry_forward_source') }}</span>
                                @endif
                                {{ $transaction->period }}
                            </td>
                            <td
                                data-label="{{ __('site.leave_balances.days') }}"
                                @class([
                                    'text-nowrap text-md-right font-weight-semibold',
                                    'text-success' => $days > 0,
                                    'text-danger' => $days < 0,
                                ])
                            >
                                {{ sprintf('%+g', $days) }}
                            </td>
                            <td data-label="{{ __('site.leave_balances.note') }}">
                                @if($transaction->application)
                                    <a
                                        href="{{ route('leave-applications.show', $transaction->application) }}"
                                        class="font-12 text-nowrap"
                                    >
                                        {{ __('site.leave_balances.application') }}: <br>
                                        {{ $transaction->application->start_date->format('d/m/Y') }}
                                        – {{ $transaction->application->end_date->format('d/m/Y') }}
                                    </a>
                                @endif
                                {{ $transaction->note ?? ($transaction->application ? '' : '-') }}
                            </td>
                            <td class="text-nowrap" data-label="{{ __('site.leave_balances.created_by') }}">
                                {{ $transaction->createdBy?->name ?? __('site.leave_balances.system') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">{{ __('site.leave_balances.history_empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$transactions" />
    </div>
</div>
