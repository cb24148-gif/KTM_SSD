<div class="d-flex gap-2 mb-4 flex-wrap">
    @foreach([
        ['invoice',      'Invoice Numbers', 'receipt',    'admin.config.invoice'],
        ['company',      'Company Info',    'building',   'admin.config.company'],
        ['tax',          'Tax & Currency',  'percent',    'admin.config.tax'],
        ['email',        'Email Templates', 'envelope',   'admin.config.email'],
    ] as [$key, $label, $icon, $route])
    <a href="{{ route($route) }}"
       class="btn btn-sm {{ ($active ?? '') === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="bi bi-{{ $icon }} me-1"></i>{{ $label }}
    </a>
    @endforeach
</div>
