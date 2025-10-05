@extends('admin.layouts.app')

@section('title', 'User Profile')

@section('content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row g-2">
            <div class="col-sm-6">
                <h4>User Profile</h4>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        {{-- <a href="{{ route('admin.dashboard') }}"> --}}
                          <a href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('admin/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item">User</li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </div>
        </div>
    </div>
    
    <!-- Profile content will go here -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4>User Profile</h4>
                </div>
                <div class="card-body">
                    <p>Profile content goes here...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection