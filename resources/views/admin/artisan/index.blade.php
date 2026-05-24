@extends('admin.partials.admin')


@section('title', 'Artisan')

@push('style')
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
                                <li class="breadcrumb-item active">Artisanats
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
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body d-flex justify-content-end">
                        <a href="{{route('admin.artisan.create')}}" class="btn btn-sm btn-primary btn-rounded btn-fw mr-2">
                            Add
                        </a>
                    </div>
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Artisant</th>
                                        <th>Phone</th>
                                        <th colspan="2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($artisans as $artisan)
                                        <tr>
                                            <td>
                                                <span class="fw-bold">{{$artisan->id}}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold"><a href="{{route('admin.artisan.view',$artisan->id)}}">{{$artisan->name}}</a></span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{$artisan->email}}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{optional($artisan->artisanat)->name}}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{optional($artisan->profile)->phone}}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1" role="group"  aria-label="Basic example">
                                                    <a href="{{route('admin.artisan.edit',$artisan->id)}}" class="btn btn-outline-primary btn-min-width box-shadow-3 mr-1 mb-1">edit</a>
                                                    <form action="{{route('admin.artisan.delete',$artisan->id)}}" method="POST">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-outline-danger btn-min-width box-shadow-3 mr-1 mb-1">delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7">No artisanats defined.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="12">
                                            <div class="float-right">
                                                {{$artisans->withQueryString()->links()}}
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
@endsection





@push('script')

@endpush
