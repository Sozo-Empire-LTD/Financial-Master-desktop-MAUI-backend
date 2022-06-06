@extends('layout.vendor')
@section('section')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">UBold</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">CRM</a></li>
                        <li class="breadcrumb-item active">Expense</li>
                    </ol>
                </div>
                <h4 class="page-title">Permissions</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card-box">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th align="start" width="60%">Permission</th>
                            <th align="right" >@lang("general.Action")</th>
                        </tr>
                        </thead>
                        <tbody>
                       @foreach($permissions as $permission)
                            <tr>
                               <td>{{$permission->name}}</td>
                               <td align="right">
                                   <a href="{{route('user.users.index')}}?permission={{$permission->slug}}" class="btn-sm btn-primary">Users</a>
                               </td>
                            </tr>
                       @endforeach

                        </tbody>
                    </table>
                </div>
                {{$permissions->links('vendor.pagination.default') }}

            </div> <!-- end card-box -->
        </div> <!-- end col -->
    </div>
@endsection
