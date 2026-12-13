@use('App\Enums\CoreRole')
@php
    $role = $role ?? null;
    $selectedPermissions = session()->hasOldInput()
        ? old('permissions', [])
        : ($rolePermissions ?? []);
@endphp

<form class="form-horizontal form-material mb-0" action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="card">
        <div class="card-header">
            {{ __('site.roles.detail') }}
        </div>
        <div class="card-body">
            <x-form.input
                name="name"
                label="{{ __('site.roles.name') }}"
                placeholder="{{ __('site.roles.name_eg') }}"
                :value="$role?->name"
                :readonly="$role && CoreRole::isCore($role->name)"
                required
            />
        </div>
    </div>

    <div class="card" data-permission-tree>
        <div class="card-header d-flex flex-wrap align-items-center">
            <span class="mr-auto">{{ __('site.roles.permissions') }}</span>
            <div class="d-flex flex-wrap align-items-center">
                <div class="custom-control custom-checkbox mr-3">
                    <input
                        id="permission-all"
                        type="checkbox"
                        class="custom-control-input"
                        data-permission-all-toggle
                    >
                    <label class="custom-control-label" for="permission-all">
                        {{ __('site.roles.select_all') }}
                    </label>
                </div>
                <div class="text-nowrap">
                    <button type="button" class="btn btn-link p-0" data-permission-collapse="hide">
                        {{ __('site.roles.collapse_all') }}
                    </button>
                    <span class="mx-2 text-muted" aria-hidden="true">|</span>
                    <button type="button" class="btn btn-link p-0" data-permission-collapse="show">
                        {{ __('site.roles.expand_all') }}
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <x-form.error name="permissions" />
            <x-form.error name="permissions.*" />
            @foreach($permissionGroups as $module => $permissions)
                <div class="border rounded mb-3" data-permission-group>
                    <div class="d-flex align-items-center bg-light border-bottom px-3 py-2">
                        <button
                            type="button"
                            class="btn btn-link text-muted p-0 mr-2"
                            data-toggle="collapse"
                            data-target="#permission-group-body-{{ $module }}"
                            aria-controls="permission-group-body-{{ $module }}"
                            aria-expanded="true"
                            aria-label="{{ __("site.roles.modules.{$module}") }}"
                        >
                            <i class="far fa-minus-square" aria-hidden="true" data-permission-collapse-icon></i>
                        </button>
                        <div class="custom-control custom-checkbox">
                            <input
                                id="permission-group-{{ $module }}"
                                type="checkbox"
                                class="custom-control-input"
                                data-permission-group-toggle
                            >
                            <label class="custom-control-label font-weight-semibold" for="permission-group-{{ $module }}">
                                {{ __("site.roles.modules.{$module}") }}
                            </label>
                        </div>
                    </div>
                    <div
                        id="permission-group-body-{{ $module }}"
                        class="collapse show"
                        data-permission-group-body
                    >
                        <div class="px-3 pt-3">
                            <div class="row">
                                @foreach($permissions as $permission)
                                    <div class="col-sm-6 col-md-4 mb-3">
                                        <div class="custom-control custom-checkbox">
                                            <input
                                                id="permission-{{ $permission->id }}"
                                                name="permissions[]"
                                                type="checkbox"
                                                class="custom-control-input"
                                                value="{{ $permission->name }}"
                                                data-permission-checkbox
                                                @checked(in_array($permission->name, $selectedPermissions, true))
                                            >
                                            <label class="custom-control-label" for="permission-{{ $permission->id }}">
                                                {{ __('site.roles.actions.' . Str::after($permission->name, '.')) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <x-form-actions
                :show-reset="false"
                show-cancel
                :url-cancel="route('roles.index')"
            />
        </div>
    </div>
</form>

@push('scripts')
    <script>
        $(function () {
            const $tree = $('[data-permission-tree]');

            function syncToggle($toggle, $checkboxes) {
                const checkedCount = $checkboxes.filter(':checked').length;

                $toggle.prop({
                    checked: $checkboxes.length > 0 && checkedCount === $checkboxes.length,
                    indeterminate: checkedCount > 0 && checkedCount < $checkboxes.length,
                });
            }

            function syncToggles() {
                $tree.find('[data-permission-group]').each(function () {
                    const $group = $(this);

                    syncToggle(
                        $group.find('[data-permission-group-toggle]'),
                        $group.find('[data-permission-checkbox]'),
                    );
                });

                syncToggle(
                    $tree.find('[data-permission-all-toggle]'),
                    $tree.find('[data-permission-checkbox]'),
                );
            }

            syncToggles();

            $tree.on('change', '[data-permission-all-toggle]', function () {
                $tree.find('[data-permission-checkbox]').prop('checked', this.checked);
                syncToggles();
            });

            $tree.on('change', '[data-permission-group-toggle]', function () {
                $(this).closest('[data-permission-group]')
                    .find('[data-permission-checkbox]')
                    .prop('checked', this.checked);
                syncToggles();
            });

            $tree.on('change', '[data-permission-checkbox]', syncToggles);

            $tree.on('click', '[data-permission-collapse]', function () {
                $tree.find('[data-permission-group-body]').collapse($(this).data('permission-collapse'));
            });

            $tree.on('show.bs.collapse hide.bs.collapse', '[data-permission-group-body]', function (event) {
                $(this).closest('[data-permission-group]')
                    .find('[data-permission-collapse-icon]')
                    .toggleClass('fa-minus-square', event.type === 'show')
                    .toggleClass('fa-plus-square', event.type === 'hide');
            });
        });
    </script>
@endpush
