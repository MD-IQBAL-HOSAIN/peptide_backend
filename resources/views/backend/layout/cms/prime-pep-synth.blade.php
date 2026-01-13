@extends('backend.master')

@section('title', 'Dashboard | Prime Pep Edit form')

@push('styles')
@endpush

@section('content')

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <h4 class="mb-sm-0">Edit About Prime Pep Synth</h4>
                </div>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Prime Pep</a></li>
                        <li class="breadcrumb-item active">Edit Prime Pep</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-lg-12 col-xl-12 col-md-12 col-sm-12">
            <div class="card box-shadow-0">
                <div class="card-body">
                    <form action="{{ route('prime-pep-synth.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" id="title" class="form-control"
                                        value="{{ old('title', $data->title) }}">
                                </div>
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="subtitle">Subtitle</label>
                                    <input type="text" name="subtitle" id="subtitle" class="form-control"
                                        value="{{ old('subtitle', $data->subtitle) }}">
                                </div>
                                @error('subtitle')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control ck-editor" rows="4">{{ old('description', $data->description) }}</textarea>
                                </div>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="feture_one">Feture text One</label>
                                    <input type="text" name="feture_one" id="feture_one" class="form-control"
                                        value="{{ old('feture_one', $data->feture_one) }}">
                                </div>
                                @error('feture_one')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="feture_two">Feture text Two</label>
                                    <input type="text" name="feture_two" id="feture_two" class="form-control"
                                        value="{{ old('feture_two', $data->feture_two) }}">
                                </div>
                                @error('feture_two')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="feture_three">Feture text Three</label>
                                    <input type="text" name="feture_three" id="feture_three" class="form-control"
                                        value="{{ old('feture_three', $data->feture_three) }}">
                                </div>
                                @error('feture_three')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- <div class="col-md-12">
                                <div class="form-group">
                                    <label for="feture_four">Feture text Four</label>
                                    <input type="text" name="feture_four" id="feture_four" class="form-control"
                                        value="{{ old('feture_four', $data->feture_four) }}">
                                </div>
                                @error('feture_four')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div> --}}
                        </div>

                        <div class="row class = mb-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="image_one">Image One</label>
                                    <input type="file" name="image_one" id="image_one" class="form-control dropify"
                                        data-default-file="{{ asset($data->image_one) }}">
                                    @error('image_one')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
@endsection

@push('scripts')
@endpush
