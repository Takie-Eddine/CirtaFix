@extends('admin.partials.admin')


@section('title', 'Edit Artisan')

@push('style')
<link rel="stylesheet" type="text/css" href="{{asset('app-assets/vendors/css/forms/wizard/bs-stepper.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('app-assets/vendors/css/forms/select/select2.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/plugins/forms/form-validation.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/plugins/forms/form-wizard.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('app-assets/vendors/css/pickers/pickadate/pickadate.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/plugins/forms/pickers/form-flat-pickr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/plugins/forms/pickers/form-pickadate.css')}}">
@endpush



@section('content')
<div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                <div class="content-header-left col-md-9 col-12 mb-2">
                    <div class="row breadcrumbs-top">
                        <div class="col-12">
                            <h2 class="content-header-title float-start mb-0">Artisan</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('admin.admin')}}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="{{route('admin.artisan')}}">Artisans</a>
                                    </li>
                                    <li class="breadcrumb-item active">Edit Artisan
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">
                    <div class="mb-1 breadcrumb-right">
                        <div class="dropdown">

                        </div>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <!-- Vertical Wizard -->
                <section class="vertical-wizard">
                    <div class="bs-stepper vertical vertical-wizard-example">
                        <div class="bs-stepper-header">
                            <div class="step" data-target="#account-details-vertical" role="tab" id="account-details-vertical-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">1</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Account Details</span>
                                        <span class="bs-stepper-subtitle">Setup Account Details</span>
                                    </span>
                                </button>
                            </div>
                            <div class="step" data-target="#personal-info-vertical" role="tab" id="personal-info-vertical-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">2</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Personal Info</span>
                                        <span class="bs-stepper-subtitle">Edit Personal Info</span>
                                    </span>
                                </button>
                            </div>
                            <div class="step" data-target="#address-step-vertical" role="tab" id="address-step-vertical-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">3</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Address</span>
                                        <span class="bs-stepper-subtitle">Edit Address</span>
                                    </span>
                                </button>
                            </div>
                            <div class="step" data-target="#social-links-vertical" role="tab" id="social-links-vertical-trigger">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-box">4</span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Work Details</span>
                                        <span class="bs-stepper-subtitle">Edit Work Details</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <form action="{{route('admin.artisan.update',$artisan->id)}}" method="POST">
                                @csrf
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <h5>Error Occured!</h5>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{$error}}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div id="account-details-vertical" class="content" role="tabpanel" aria-labelledby="account-details-vertical-trigger">
                                    <div class="content-header">
                                        <h5 class="mb-0">Account Details</h5>
                                        <small class="text-muted">Edit Your Account Details.</small>
                                    </div>
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-username">Username</label>
                                            <input type="text" id="vertical-username" name="username" value="{{ old('username', $artisan->name) }}" class="form-control" placeholder="johndoe" />
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-email">Email</label>
                                            <input type="email" id="vertical-email" class="form-control" name="email" value="{{ old('email', $artisan->email) }}" placeholder="john.doe@email.com" aria-label="john.doe" />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-1 form-password-toggle col-md-6">
                                            <label class="form-label" for="vertical-password">Password</label>
                                            <input type="password" id="vertical-password" name="password"  class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        </div>
                                        <div class="mb-1 form-password-toggle col-md-6">
                                            <label class="form-label" for="vertical-confirm-password">Confirm Password</label>
                                            <input type="password" id="vertical-confirm-password" name="password_confirmation"  class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary btn-prev" disabled>
                                            <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-next">
                                            <span class="align-middle d-sm-inline-block d-none">Next</span>
                                            <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>
                                        </button>
                                    </div>
                                </div>
                                <div id="personal-info-vertical" class="content" role="tabpanel" aria-labelledby="personal-info-vertical-trigger">
                                    <div class="content-header">
                                        <h5 class="mb-0">Personal Info</h5>
                                        <small>Edit Your Personal Info.</small>
                                    </div>
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-first-name">First Name</label>
                                            <input type="text" id="vertical-first-name" name="first_name" value="{{ old('first_name', $artisan->profile->first_name ?? '') }}" class="form-control" placeholder="John" />
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-last-name">Last Name</label>
                                            <input type="text" id="vertical-last-name" name="last_name" value="{{ old('last_name', $artisan->profile->last_name ?? '') }}" class="form-control" placeholder="Doe" />
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="fp-default">Phone</label>
                                            <input type="text" id="fp-default" class="form-control " name="phone" placeholder="+1023456" value="{{ old('phone', $artisan->profile->phone ?? '') }}"/>
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="fp-default">Birthday</label>
                                            <input type="date" id="fp-default" class="form-control flatpickr-basic flatpickr-input active" name="birthday" placeholder="18 June, 2020" value="{{ old('birthday', $artisan->profile->birthday ?? '') }}"/>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-primary btn-prev">
                                            <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-next">
                                            <span class="align-middle d-sm-inline-block d-none">Next</span>
                                            <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>
                                        </button>
                                    </div>
                                </div>
                                <div id="address-step-vertical" class="content" role="tabpanel" aria-labelledby="address-step-vertical-trigger">
                                    <div class="content-header">
                                        <h5 class="mb-0">Address</h5>
                                        <small>Edit Your Address.</small>
                                    </div>
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-country">Country</label>
                                            <select class="select2 w-100" id="vertical-country" name="country" >
                                                <option label=" ">Select Country</option>
                                                @foreach ($countries as $country => $value)
                                                    <option value="{{$country}}" @selected(old('country', $artisan->profile->country ?? '') == $country)>{{$value}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="city2">City</label>
                                            <input type="text" id="city2" class="form-control" name="city" value="{{ old('city', $artisan->profile->city ?? '') }}" required placeholder="Birmingham" />
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-address">Address</label>
                                            <input type="text" id="vertical-address" class="form-control" name="addres" value="{{ old('addres', $artisan->profile->street_address ?? '') }}" placeholder="98  Borough bridge Road, Birmingham" />
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="pincode2">Pincode</label>
                                            <input type="number" id="pincode2" class="form-control" name="pincode" value="{{ old('pincode', $artisan->profile->pincode ?? '') }}" placeholder="658921" />
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-primary btn-prev">
                                            <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-next">
                                            <span class="align-middle d-sm-inline-block d-none">Next</span>
                                            <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>
                                        </button>
                                    </div>
                                </div>
                                <div id="social-links-vertical" class="content" role="tabpanel" aria-labelledby="social-links-vertical-trigger">
                                    <div class="content-header">
                                        <h5 class="mb-0">Work Details</h5>
                                        <small>Enter Your Work Details.</small>
                                    </div>
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="language">Artisanat</label>
                                            <select class="select2 w-100"  id="language" name="artisanat">
                                                @forelse ($artisanats as $item)
                                                    <option value="{{ $item->id }}"  @selected(old('artisanat', $artisan->artisanat_id) == $item->id)> {{ $item->name }}</option>
                                                @empty
                                                    <option>if you didn't found contact us</option>
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="city2">City</label>
                                            <input type="text" id="city2" class="form-control" name="city" value="{{ old('city', $artisan->profile->city ?? '') }}" required placeholder="Birmingham" />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-google">Address</label>
                                            <input type="text" id="vertical-google" name="address_work" value="{{ old('address_work', $artisan->profile->address_work ?? '') }}" required class="form-control" placeholder="" />
                                        </div>
                                        <div class="mb-1 col-md-6">
                                            <label class="form-label" for="vertical-linkedin">N° Trade License </label>
                                            <input type="text" id="vertical-linkedin" class="form-control" name="trade_license" value="{{ old('trade_license', $artisan->profile->trade_license ?? '') }}" placeholder="" />
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-primary btn-prev">
                                            <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                        </button>
                                        <button class="btn btn-success " type="submit">Submit</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </section>
                <!-- /Vertical Wizard -->
            </div>
        </div>
</div>
@endsection





@push('script')
    <script src="{{asset('app-assets/js/scripts/forms/form-wizard.js')}}"></script>
    <script src="{{asset('app-assets/vendors/js/forms/wizard/bs-stepper.min.js')}}"></script>
    <script src="{{asset('app-assets/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('app-assets/vendors/js/forms/validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('app-assets/vendors/js/pickers/pickadate/picker.js')}}"></script>

<script src="{{asset('app-assets/vendors/js/pickers/pickadate/picker.date.js')}}"></script>

<script src="{{asset('app-assets/vendors/js/pickers/pickadate/picker.time.js')}}"></script>

<script src="{{asset('app-assets/vendors/js/pickers/pickadate/legacy.js')}}"></script>

<script src="{{asset('app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>

<script src="{{asset('app-assets/js/scripts/forms/pickers/form-pickers.js')}}"></script>
@endpush
