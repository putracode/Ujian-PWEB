@extends('layout.back')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Tambah Data</div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group @error('nama') has-error  @enderror">
                                <label for="nama">Namsa</label>
                                <input type="text" class="form-control" id="nama" placeholder="Masukkan nama" />
                                @error('nama')
                                    <small class="form-text text-muted text-danger">{{ message }}</small>
                                @enderror
                            </div>
                            <div class="form-group @error('email') has-error @enderror">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="Masukkan Email" />
                                @error('email')
                                    <small class="form-text text-muted text-danger">{{ message }}</small>
                                @enderror
                            </div>
                            <div class="form-group @error('password') has-error @enderror">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" placeholder="Password" />
                                @error('password')
                                    <small class="form-text text-muted text-danger">{{ message }}</small>
                                @enderror
                            </div>
                            <div class="form-group has-error has-feedback">
                                <label for="errorInput">Error Input</label>
                                <input type="text" id="errorInput" value="Error" class="form-control" />
                                <small id="emailHelp" class="form-text text-muted text-danger">Please provide a valid
                                    informations.</small>
                            </div>
                            <div class="form-group">
                                <label>Gender</label><br />
                                <div class="d-flex">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="flexRadioDefault1" />
                                        <label class="form-check-label" for="flexRadioDefault1">
                                            Male
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault"
                                            id="flexRadioDefault2" checked />
                                        <label class="form-check-label" for="flexRadioDefault2">
                                            Female
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="comment">Comment</label>
                                <textarea class="form-control" id="comment" rows="5">
                          </textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-action">
                    <button class="btn btn-success">Submit</button>
                    <button class="btn btn-danger">Cancel</button>
                </div>
            </div>
        </div>
    </div>
@endsection
