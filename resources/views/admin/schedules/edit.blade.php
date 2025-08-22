@extends('layouts.admin')

@section('title', 'Edit Jadwal Dokter')
@section('content')
<div class="section">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Edit Jadwal Praktik</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
                @csrf
                @method('PUT')

               @include('admin.schedules._form', ['schedule' => $schedule])

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.schedule.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection