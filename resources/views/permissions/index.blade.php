@extends('layout.vendor')
@section('section')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Permissions</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card-box">
                <div class="table-responsive">
                    <table class="table mb-0">
                        
                            <th align="start" width="60%">Permission</th>
                       
                        <tbody>
                            <tr>
                                <td>
                                    @csrf
                                    <div class="col-lg-15">
                                        <div class="card-box">
                                            <div class="row">
                                                @foreach($permissions as $perm)
                                                    <div class="form-group col-sm-2 col-md-3">
                                                        <div class="custom-control custom-checkbox">
                                                            <input disabled checked type="checkbox" class="custom-control-input toggle" value="{{$perm->id}}" name="permissions[]" id="{{$perm->slug}}">
                                                            <label class="custom-control-label font-weight-normal" for="{{$perm->slug}}">{{$perm->name}}</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div> <!-- end card-box-->
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
@endsection
