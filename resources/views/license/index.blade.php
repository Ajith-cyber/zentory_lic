@extends('layouts.default')

@section('title', 'License Manager')

@section('content')
<div class="row">
  <div class="col-md-8 col-md-offset-2">

    {{-- ── Page Header ── --}}
    <div class="page-header">
      <h1>
        <i class="fas fa-key"></i>
        License Manager
        <small>Super Admin Only</small>
      </h1>
    </div>

    {{-- ── Success Message ── --}}
    @if(session('success'))
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
      </div>
    @endif

    {{-- ── Error Message ── --}}
    @if(session('error'))
      <div class="alert alert-danger">
        <i class="fas fa-times-circle"></i>
        {{ session('error') }}
      </div>
    @endif

    {{-- ══════════════════════════════════ --}}
    {{-- Current License Status Card       --}}
    {{-- ══════════════════════════════════ --}}
    <div class="box {{ $isActive ? 'box-success' : 'box-danger' }}">
      <div class="box-header with-border">
        <h3 class="box-title">
          <i class="fas fa-info-circle"></i>
          Current License Status
        </h3>
      </div>
      <div class="box-body">

        @if($license)
          <table class="table table-bordered">
            <tr>
              <th style="width:200px">Status</th>
              <td>
                @if($isActive)
                  <span class="label label-success">
                    <i class="fas fa-check"></i> ACTIVE
                  </span>
                @elseif($isExpired)
                  <span class="label label-danger">
                    <i class="fas fa-times"></i> EXPIRED
                  </span>
                @else
                  <span class="label label-warning">
                    <i class="fas fa-pause"></i> INACTIVE
                  </span>
                @endif
              </td>
            </tr>
            <tr>
              <th>Client ID</th>
              <td>{{ $license->client_id ?? 'N/A' }}</td>
            </tr>
            <tr>
              <th>Plan</th>
              <td>
                <span class="label label-info">
                  {{ strtoupper($license->plan ?? 'N/A') }}
                </span>
              </td>
            </tr>
            <tr>
              <th>Activated On</th>
              <td>{{ $license->activated_at ? $license->activated_at->format('d M Y, h:i A') : 'N/A' }}</td>
            </tr>
            <tr>
              <th>Expires On</th>
              <td>
                {{ $license->expires_at ? $license->expires_at->format('d M Y, h:i A') : 'N/A' }}
              </td>
            </tr>
            <tr>
              <th>Days Remaining</th>
              <td>
                @if($isExpired)
                  <span class="text-danger"><strong>EXPIRED</strong></span>
                @elseif($expiringSoon)
                  <span class="text-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>{{ $daysLeft }} days</strong> — Renew soon!
                  </span>
                @else
                  <span class="text-success">
                    <strong>{{ $daysLeft }} days</strong>
                  </span>
                @endif
              </td>
            </tr>
          </table>

          {{-- Deactivate Button --}}
          @if($isActive)
            <form action="{{ route('license.deactivate') }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to deactivate the license?')">
              @csrf
              <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-power-off"></i> Deactivate License
              </button>
            </form>
          @endif

        @else
          {{-- No license found --}}
          <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>No license found!</strong>
            Please enter your license key below to activate the application.
          </div>
        @endif

      </div>
    </div>

    {{-- ══════════════════════════════════ --}}
    {{-- Enter New License Key Form        --}}
    {{-- ══════════════════════════════════ --}}
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">
          <i class="fas fa-plus-circle"></i>
          {{ $license ? 'Enter New License Key' : 'Activate License' }}
        </h3>
      </div>
      <div class="box-body">

        <form action="{{ route('license.store') }}" method="POST">
          @csrf

          <div class="form-group {{ $errors->has('license_key') ? 'has-error' : '' }}">
            <label for="license_key">
              <i class="fas fa-key"></i>
              License Key <span class="text-danger">*</span>
            </label>
            <textarea
              name="license_key"
              id="license_key"
              class="form-control"
              rows="4"
              placeholder="Paste your license key here..."
              style="font-family: monospace; font-size: 12px;"
            ></textarea>

            @if($errors->has('license_key'))
              <span class="help-block text-danger">
                {{ $errors->first('license_key') }}
              </span>
            @endif

            <span class="help-block">
              <i class="fas fa-info-circle"></i>
              Contact your vendor to get a valid license key.
            </span>
          </div>

          <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-check"></i>
            Activate License
          </button>

        </form>

      </div>
    </div>

  </div>
</div>
@stop
