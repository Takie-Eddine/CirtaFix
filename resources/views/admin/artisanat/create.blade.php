@extends('admin.partials.admin')


@section('title', 'Add Artisanat')

@push('style')
<link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/core/menu/menu-types/vertical-menu.css')}}">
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
                            <h2 class="content-header-title float-start mb-0">Artisanat</h2>
                            <div class="breadcrumb-wrapper">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('admin.admin')}}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="{{route('admin.artisanat')}}">Artisants</a>
                                    </li>
                                    <li class="breadcrumb-item active"><a href="">Add Artisanat</a>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-header-right text-md-end col-md-3 col-12 d-md-block d-none">

                </div>
            </div>
            <div class="content-body">
                <!-- Basic multiple Column Form section start -->
                <section id="multiple-column-form">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Add Artisanat</h4>
                                </div>
                                <div class="card-body">
                                    <form class="form" method="POST" action="{{route('admin.artisanat.store')}}">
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
                                        <div class="row">
                                            <div class="col-md-12 col-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="first-name-column">First Name</label>
                                                    <input type="text" id="first-name-column" name="name" value="{{old('name')}}" class="form-control" placeholder="Name" required />
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-12">
                                                <div class="mb-1">
                                                    <label class="form-label" for="first-name-column">Description</label>
                                                    <textarea data-length="20" class="form-control char-textarea" name="description" id="textarea-counter" rows="3" placeholder="Description" style="height: 100px">
                                                        {{old('description')}}
                                                    </textarea>
                                                </div>
                                            {{-- <small class="textarea-counter-value float-end"><span class="char-count">0</span> / 50 </small> --}}
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary me-1">Submit</button>
                                                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Basic Floating Label Form section end -->

            </div>
        </div>
</div>
@endsection





@push('script')

@endpush
