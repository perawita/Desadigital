@include('operator.desa.edit', [
    'isAdminPortal'   => true,
    'editRouteName'   => 'admin.portal_setting.edit',
    'formAction'      => route('admin.portal_setting.update'),
    'formMethod'      => 'PATCH',
    'portal'          => $portal,
    'perangkatList'   => $perangkatList,
    'controlSummary'  => $controlSummary ?? null,
    'activeTemplates' => $activeTemplates ?? null,
    'totalTemplates'  => $totalTemplates ?? 0,
])
