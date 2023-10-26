@if ($type == 1)
    <a href="{{ route('user.shop.sales.show', $slug ?? '') }}" class="btn btn-outline-light action-icon">
        <span>@lang('general.View')</span> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
@endif

@if ($type == 2)
    <a href="{{ route('user.shop.purchase.show', $slug ?? '') }}" class="action-icon"> <span>View</span> <i
            class="fa fa-arrow-alt-circle-right"></i></a>
@endif


@if ($type == 5)
    <a href="{{ route('user.shop.promotions.show', $slug ?? '') }}" class="btn btn-outline-light action-icon">
        <span>@lang('general.View')</span> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
@endif


@if ($type == 4)
    <a href="{{ route('user.expenses.show', $slug ?? '') }}" class="btn btn-outline-light action-icon">
        <span>@lang('general.View')</span> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
@endif

@if ($type == 3)
    <a href="{{ route('user.income.show', $slug ?? '') }}" class="btn btn-outline-light action-icon">
        <span>@lang('general.View')</span> <i class="mdi mdi-arrow-right-bold-circle"></i></a>
@endif
