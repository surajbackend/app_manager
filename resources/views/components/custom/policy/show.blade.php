@extends('layouts.app')

@section('content')
<div class="content-header">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">{{$segment_name}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $policy->policy_name }}</li>
            </ol>
        </nav>
    </div>
</div><!-- content-header -->

@include('partials.message')
<div class="card card-body paper-section">
    <div class="bond-logo">
        @if(Org::getOrganization()->logo)
        <img src="{{ Org::getOrganization()->logo }}">
        @else
        <img src="{{ COMMON_LOGO }}" style="background-color: #FFFFFF;">
        @endif
        <h1 style="text-align:center">{{ $policy->policy_name }}</h1>
    </div>

    <div class="last_update_policy" style="text-align: right; color: #FFFFFF; background-color: #000; padding-right: 10px;">
        Last updated on: {{ \Carbon\Carbon::parse($policy->updated_at)->format('d-m-Y') }}
    </div>

    @if(isset($policy->file_path) && !empty($policy->file_path))
        <iframe src="{{ $policy->file_path }}#toolbar=0" title="{{ $policy->policy_name }}" width="100%" style="height: 70vh;"></iframe>
    @else
        <p>No file available for this policy.</p>
    @endif
</div>
@endsection
