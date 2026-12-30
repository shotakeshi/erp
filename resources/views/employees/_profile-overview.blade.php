<div class="row">
    <div class="col-lg-6 d-flex">
        <div class="card w-100">
            <div class="card-body">
                <h4 class="header-title mt-0 mb-3">{{ __('site.employees.personal_information') }}</h4>
                <div class="mb-3">
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-user',
                        'label' => __('site.employees.full_name'),
                        'value' => $employee->full_name,
                    ])
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-envelope',
                        'label' => __('site.employees.email'),
                        'value' => $employee->email,
                        'url' => $employee->email ? 'mailto:'.$employee->email : null,
                    ])
                    @can('viewSensitive', $employee)
                        @include('employees._profile-field', [
                            'icon' => 'fas fa-phone',
                            'label' => __('site.employees.phone'),
                            'value' => format_phone($employee->phone),
                        ])
                        @include('employees._profile-field', [
                            'icon' => 'fas fa-birthday-cake',
                            'label' => __('site.employees.dob'),
                            'value' => $employee->dob?->format('d/m/Y'),
                        ])
                    @endcan
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-venus-mars',
                        'label' => __('site.employees.employee_gender'),
                        'value' => $employee->gender?->label(),
                    ])
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 d-flex">
        <div class="card w-100">
            <div class="card-body">
                <h4 class="header-title mt-0 mb-3">{{ __('site.employees.employment_details') }}</h4>
                <div class="mb-n3">
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-briefcase',
                        'label' => __('site.employees.position'),
                        'value' => $employee->position?->name,
                    ])
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-building',
                        'label' => __('site.employees.department'),
                        'value' => $employee->department?->name,
                    ])
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-user-tie',
                        'label' => __('site.employees.reporting_manager'),
                        'value' => $employee->reportingManager?->full_name,
                        'url' => $employee->reportingManager ? route('employees.show', $employee->reportingManager) : null,
                    ])
                    @include('employees._profile-field', [
                        'icon' => 'far fa-calendar-alt',
                        'label' => __('site.employees.date_of_joining'),
                        'value' => $employee->date_of_joining?->format('d/m/Y'),
                    ])
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-file-contract',
                        'label' => __('site.employees.contract_type'),
                        'value' => $employee->contract_type?->label(),
                    ])
                </div>
            </div>
        </div>
    </div>
</div>

@can('viewSensitive', $employee)
    <div class="card">
        <div class="card-body">
            <h4 class="header-title mt-0 mb-3">{{ __('site.employees.address') }}</h4>
            <div class="row mb-n3">
                <div class="col-lg-6">
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-map-marker-alt',
                        'label' => __('site.employees.address'),
                        'value' => $employee->address,
                    ])
                </div>
                <div class="col-md-6 col-lg-3">
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-map-pin',
                        'label' => __('site.employees.state'),
                        'value' => $ward['name_with_type'] ?? null,
                    ])
                </div>
                <div class="col-md-6 col-lg-3">
                    @include('employees._profile-field', [
                        'icon' => 'fas fa-map',
                        'label' => __('site.employees.city'),
                        'value' => $province['name_with_type'] ?? null,
                    ])
                </div>
            </div>
        </div>
    </div>
@endcan
