@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard')

@section('content')

<div class="row g-4">

    <!-- CARD 1 -->
    <div class="col-md-4">

        <div class="card border-0 shadow-sm p-4">

            <h6>Jumlah Balita</h6>

            <h2 class="text-success fw-bold">
                120
            </h2>

        </div>

    </div>

    <!-- CARD 2 -->
    <div class="col-md-4">

        <div class="card border-0 shadow-sm p-4">

            <h6>Ibu Hamil</h6>

            <h2 class="text-success fw-bold">
                45
            </h2>

        </div>

    </div>

    <!-- CARD 3 -->
    <div class="col-md-4">

        <div class="card border-0 shadow-sm p-4">

            <h6>Lansia</h6>

            <h2 class="text-success fw-bold">
                60
            </h2>

        </div>

    </div>

</div>

@endsection