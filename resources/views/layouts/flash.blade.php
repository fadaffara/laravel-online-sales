@if (session('success'))
    <div class="card flash success" role="status" style="border-left: 4px solid #2e7d32; margin-bottom: 16px;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="card flash error" role="alert" style="border-left: 4px solid #c62828; margin-bottom: 16px;">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="card flash error" role="alert" style="border-left: 4px solid #c62828; margin-bottom: 16px;">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach ($errors->all() as $error)
                <li class="validation-error">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif