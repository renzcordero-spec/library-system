{{-- SUCCESS MESSAGE --}}

@if(session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif


{{-- ERROR MESSAGE --}}

@if(session('error'))
    <div class="alert alert-error" role="alert">
        {{ session('error') }}
    </div>
@endif


{{-- STATUS MESSAGE --}}

@if(session('status'))
    <div class="alert alert-success" role="alert">
        {{ session('status') }}
    </div>
@endif


{{-- WARNING MESSAGE --}}

@if(session('warning'))
    <div class="alert alert-warning" role="alert">
        {{ session('warning') }}
    </div>
@endif


{{-- VALIDATION ERRORS --}}

@if($errors->any())

    <div class="alert alert-error" role="alert">

        <strong>
            Please correct the following errors:
        </strong>

        @foreach($errors->all() as $error)

            <div>{{ $error }}</div>

        @endforeach

    </div>

@endif
