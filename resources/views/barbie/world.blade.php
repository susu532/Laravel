@extends('layout.default')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Barbie World</h4>
                </div>
                <div class="card-body">
                    <p>Click on the images to reveal a message!</p>
                    <div class="row">
                        <div class="col-md-4">
                            <img src="{{ asset('images/card/1.png') }}" class="img-fluid barbie-image" alt="Barbie Image 1" data-message="You are a star!">
                        </div>
                        <div class="col-md-4">
                            <img src="{{ asset('images/card/2.png') }}" class="img-fluid barbie-image" alt="Barbie Image 2" data-message="Dream big, sparkle more!">
                        </div>
                        <div class="col-md-4">
                            <img src="{{ asset('images/card/3.png') }}" class="img-fluid barbie-image" alt="Barbie Image 3" data-message="Be your own kind of beautiful.">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.barbie-image').forEach(item => {
        item.addEventListener('click', event => {
            alert(event.target.dataset.message);
        })
    })
</script>
@endpush
