<div class="border-top pt-3 mt-3">
    <p class="font-14 font-weight-semibold mb-2">{{ __('site.employees.personal_information') }}</p>
    <div class="row">
        <div class="col-md-6">
            <ul class="list-unstyled mb-0">
                <li class="d-flex mb-2">
                    <i class="fas fa-user fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                    <span>
                        <span class="text-muted">{{ __('site.employees.full_name') }}:</span>
                        {{ $employee->full_name }}
                    </span>
                </li>
                @can('viewSensitive', $employee)
                    <li class="d-flex mb-2">
                        <i class="fas fa-phone fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                        <span>
                            <span class="text-muted">{{ __('site.employees.phone') }}:</span>
                            {{ $employee->phone ?? '-' }}
                        </span>
                    </li>
                @endcan
            </ul>
        </div>
        <div class="col-md-6">
            <ul class="list-unstyled mb-0">
                @can('viewSensitive', $employee)
                    <li class="d-flex mb-2">
                        <i class="fas fa-birthday-cake fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                        <span>
                            <span class="text-muted">{{ __('site.employees.dob') }}:</span>
                            {{ $employee->dob?->format('d/m/Y') ?? '-' }}
                        </span>
                    </li>
                @endcan
                <li class="d-flex">
                    <i class="fas fa-venus-mars fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                    <span>
                        <span class="text-muted">{{ __('site.employees.employee_gender') }}:</span>
                        {{ $employee->gender?->label() ?? '-' }}
                    </span>
                </li>
            </ul>
        </div>
    </div>
</div>

@can('viewSensitive', $employee)
    <div class="border-top pt-3 mt-3">
        <p class="font-14 font-weight-semibold mb-2">{{ __('site.employees.address') }}</p>
        <ul class="list-unstyled mb-0">
            <li class="d-flex mb-2">
                <i class="fas fa-map-marker-alt fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                <span class="text-break">
                    <span class="text-muted">{{ __('site.employees.address') }}:</span>
                    {{ $employee->address ?? '-' }}
                </span>
            </li>
            <li class="d-flex mb-2">
                <i class="fas fa-map fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                <span>
                    <span class="text-muted">{{ __('site.employees.city') }}:</span>
                    {{ $province['name_with_type'] ?? '-' }}
                </span>
            </li>
            <li class="d-flex">
                <i class="fas fa-map-pin fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                <span>
                    <span class="text-muted">{{ __('site.employees.state') }}:</span>
                    {{ $ward['name_with_type'] ?? '-' }}
                </span>
            </li>
        </ul>
    </div>
@endcan

<div class="border-top pt-3 mt-3">
    <p class="font-14 font-weight-semibold mb-2">{{ __('site.employees.employment_details') }}</p>
    <div class="row">
        <div class="col-md-6">
            <ul class="list-unstyled mb-0">
                <li class="d-flex mb-2">
                    <i class="fas fa-user-tie fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                    <span>
                        <span class="text-muted">{{ __('site.employees.reporting_manager') }}:</span>
                        @if ($employee->reportingManager)
                            <a href="{{ route('employees.show', $employee->reportingManager) }}">{{ $employee->reportingManager->full_name }}</a>
                        @else
                            -
                        @endif
                    </span>
                </li>
                <li class="d-flex mb-2">
                    <i class="far fa-calendar-alt fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                    <span>
                        <span class="text-muted">{{ __('site.employees.date_of_joining') }}:</span>
                        {{ $employee->date_of_joining?->format('d/m/Y') ?? '-' }}
                    </span>
                </li>
            </ul>
        </div>
        <div class="col-md-6">
            <ul class="list-unstyled mb-0">
                <li class="d-flex">
                    <i class="fas fa-file-contract fa-fw text-muted mt-1 mr-2" aria-hidden="true"></i>
                    <span>
                        <span class="text-muted">{{ __('site.employees.contract_type') }}:</span>
                        {{ $employee->contract_type?->label() ?? '-' }}
                    </span>
                </li>
            </ul>
        </div>
    </div>
</div>
