@if($status == 'active')
    <span class="badge bg-soft-success text-success">Active</span>
@endif

@if($status == 'suspended')
    <span class="badge bg-soft-danger text-danger">Suspended</span>
@endif

@if($status == 'deleted')
    <span class="badge bg-soft-danger text-danger">deleted</span>
@endif

@if($status == 'awaiting approval')
    <span class="badge badge-success px-3">Awaiting Approval</span>
@endif

@if($status == 'paid')
    <span class="badge badge-success px-3">Paid</span>
@endif

@if($status == 'Paid')
    <span class="badge badge-success px-3">Paid</span>
@endif

@if($status == 'unpaid')
    <span class="badge badge-warning">Unpaid</span>
@endif

@if($status == 'limited')
    <span class="badge badge-warning">Limited</span>
@endif

@if($status == 'pending')
    <span class="badge badge-warning">Pending</span>
@endif


@if($status == 'in')
    <span class="badge badge-success">Transfer In</span>
@endif


@if($status == 'out')
    <span class="badge badge-warning">Transfer Out</span>
@endif

