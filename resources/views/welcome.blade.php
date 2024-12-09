<!DOCTYPE html>
<html lang="en">

<head>
    {{-- <!– PWA –> --}}

    <meta name=”theme-color” content=”#6777ef” />
    <link rel=”apple-touch-icon” href="{{ asset('logo.png') }}">
    <link rel=”manifest” href="{{ asset('manifest.json') }}">
    <title>Financial Master</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="{{ url('/image/favicon.png') }}" type="image/gif" sizes="16x16">
    <link rel="stylesheet" type="text/css" href="{{ url('/css/vendor.bundle.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('/css/style.css') }}">
</head>

<body data-spy="scroll" data-target="#navbar" data-offset="70">

    <!-- Preloader -->
    <div id="preloader">
        <div id="status">&nbsp;</div>
    </div>
    <!--  -->

    <!-- header -->
    <header>
        <!-- navbar -->
        <nav id="navbar" class="navbar navbar-custom navbar-fixed-top" data-spy="affix" data-offset-top="70">
            <div class="container">
                <div class="row">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header page-scroll">
                        <button type="button" class="navbar-toggle" data-toggle="collapse"
                            data-target="#bs-example-navbar-collapse-1">
                            <i class="fa fa-bars"></i>
                        </button>
                        <a class="navbar-brand page-scroll logo-light" href="{{ route('home') }}"><img alt=""
                                src="{{ url('/') }}/image/logo.png"></a>
                        <a class="navbar-brand page-scroll logo-clr" href="{{ route('home') }}"><img alt=""
                                src="{{ url('/') }}/image/logo-clr.png"></a>
                    </div>

                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <div class="right-nav text-right">
                            <ul class="nav navbar-nav menu">
                                <li>
                                    <a href="#home">@lang('welcome.Home')</a>
                                </li>
                                <li>
                                    <a href="#overview">@lang('welcome.Overview')</a>
                                </li>
                                <li>
                                    <a href="#feature">@lang('welcome.Feature')</a>
                                </li>
                                <li>
                                    <a href="#pricing">@lang('welcome.Pricing')</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="mdi mdi-translate"></i> Language
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="languageDropdown">
                                        @php
                                            $locale = \Illuminate\Support\Facades\App::getLocale();
                                        @endphp
                                       
                                        <a href="/language/en" class="dropdown-item notify-item">
                                            @if ($locale == 'en')
                                                <h6 style="color:blue; margin-left: 10px;">EN</h5>
                                            @else
                                            <h6 style="color:red; margin-left: 10px;">EN</h5>
                                            @endif
                                        </a>
                                        <a href="/language/fr" class="dropdown-item notify-item">
                                            @if ($locale == 'fr')
                                                <h6 style="color:blue; margin-left: 10px;">FR</h5>
                                            @else
                                                <h6 style="color:red; margin-left: 10px;">FR</h5>
                                            @endif
                                        </a>
                                    </div>
                                </li>
                            </ul>
                            <div class="nav-btn">
                                <a href="{{ route('user.register') }}" class="btn btn-border">@lang('welcome.Create Account')</a>
                           
                                <a href="{{ route('user.login') }}" class="btn btn-border">@lang('welcome.Sign In')</a>
                            </div>
                            

                            
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <!-- End navbar -->

        <!-- banner -->
        <div id="home" class="hero grdnt-yellow bg-trans-2 style-wave-2">
            <div class="container">
                <div class="row hero-content">
                    <div class="row">
                        <div class="col-sm-6 col-md-5">
                            <div class="intro-text light">
                                <h1>@lang('welcome.Flexible accounting for small businesses')</h1>
                                <div class="spce"></div>
                                <p class="large">@lang('welcome.Track Income & Expenditures, run reports and more - all in one place.')</p>
                                <!-- <div class="btn-holder">
                                    <a href="{{ route('user.login') }}"><img alt=""
                                            src="image/is-badge.png"></a>
                                    <a href="{{ route('user.register') }}"><img alt=""
                                            src="image/an-badge.png"></a>
                                </div>   -->
                                <div class="btn-holder grad-yellow">
                                    <a class="btn grdnt-yellow" href="{{ route('user.login') }}">
                                        <i class="fa fa-unlock" aria-hidden="true"></i><span>Sign in</span></a>
                                    <a class="btn grdnt-yellow fill" href="{{ route('user.register') }}">
                                        <i class="fa fa-paper-plane clip-txt ,mt-5" aria-hidden="true"></i><span
                                            class="clip-txt">Create account</span></a>
                                </div>

                            </div>
                        </div>
                        <div class="col-sm-6 col-md-7 img-pre jump-anim">
                            <img alt="" src="image/img-l.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Banner -->

    </header>
    <!-- End header -->

    <!-- Overview -->
    <section id="overview" class="sec-pad-lg">
        <div class="container">
            <div class="row">
                <div class="row">
                    <div class="flx-container res-center-sm align-flx-center flx-off-sm row">
                        <div class="col-md-4 col-sm-6 res-margin-sm animated wow fadeInUp" data-wow-duration="2s">
                            <div class="text">
                                <h3>Financial Master is a retail management system.</h3>
                                <div class="spce"></div>
                                <p>Basic accounting, inventory management, point of sales, and reporting. Designed for
                                    small and medium sized businesses/organizations</p>
                            </div>
                            <div class="btn-holder grad-yellow">
                                    <a class="btn grdnt-yellow" href="{{ route('user.login') }}">
                                        <i class="fa fa-unlock" aria-hidden="true"></i><span>Sign in</span></a>
                                    <a class="btn grdnt-yellow fill" href="{{ route('user.register') }}">
                                        <i class="fa fa-paper-plane clip-txt ,mt-5" aria-hidden="true"></i><span
                                            class="clip-txt">Create account</span></a>
                                </div>

                        </div>
                        <div class="col-md-7 col-md-offset-1 col-sm-6 animated wow fadeInUp" data-wow-duration="4s">
                            <img alt="" src="image/img-j.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // -->

    <!--overview 2  -->
    <section class="sec-pad-lg pt-0">
        <div class="container">
            <div class="row">
                <div class="row">
                    <div class="flx-container res-center-sm align-flx-center flx-off-xs row">
                        <div class="col-sm-5 col-md-5 res-margin-sm">
                            <div class="overview-img wow animated fadeInUp" data-wow-duration="1.2s"
                                data-wow-delay=".2s">
                                <img alt="" src="image/img-k.png">
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-5 col-md-offset-2">
                            <div class="overview-text wow animated fadeInUp" data-wow-duration="1.2s"
                                data-wow-delay=".2s">
                                <div class="text grad-blue">
                                    <h3>Built for your proper financial recording</h3>
                                    <p>Speed up report
                                        generation, perform accurate calculations, experience seamless stock management
                                        and
                                        present different types of reports in real-time</p>
                                </div>
                                <div class="btn-holder grad-yellow">
                                    <a class="btn grdnt-yellow" href="{{ route('user.login') }}">
                                        <i class="fa fa-unlock" aria-hidden="true"></i><span>Sign in</span></a>
                                    <a class="btn grdnt-yellow fill" href="{{ route('user.register') }}">
                                        <i class="fa fa-paper-plane clip-txt ,mt-5" aria-hidden="true"></i><span
                                            class="clip-txt">Create account</span></a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  -->

    <!-- Feature -->
    <section id="feature" class="bg-memphis sec-pad">
        <div class="container">
            <div class="row">
                <div class="section-text grad-yellow text-center  wow animated fadeInUp" data-wow-duration="1s"
                    data-wow-delay=".2s">
                    <p class="meta-head">@lang('welcome.Why use Financial Master?')</p>
                    <h3>@lang('welcome.Track Income & Expenditures, run reports and more - all in one place.')</h3>
                </div>
                <div class="items row">
                    <div class="text-center col-feat shad-item">
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.2s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-pie-chart"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Access anytime, on any device')</h5>
                                <p>@lang('welcome.Access your business/organisation data from any location and device that can browse the web.')</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.4s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-credit-card"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Easily track your cash flow')</h5>
                                <p>@lang('welcome.Keep yourself up to date with the financial and cash flow situation of your business/organisation')</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.6s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-bell"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Build better business insights')</h5>
                                <p>@lang('welcome.Get and overall sight of your business/ organisation interns of income and expenditure which will help you make better managerial decisions.')</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.8s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-stats-up"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Easy Dashboard')</h5>
                                <p>@lang('welcome.at a glance, view business in graphs, figures and more.')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="items row">
                    <div class="text-center col-feat shad-item">
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.8s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-import"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Bulk Product Imports')</h5>
                                <p>@lang('welcome.The software allows you to upload all your products in a bulk upload.')</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.8s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-share"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Stock Transfers and Multi-store Management')</h5>
                                <p>@lang('welcome.For a store with more than one physical location')</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.8s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-files"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Daily and Periodic Profit, Sales and Product Reports.')</h5>
                                <p>@lang('welcome.The right reports can help you maintain a connection')</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 res-margin wow animated fadeInUp" data-wow-duration="1.8s"
                            data-wow-delay=".2s">
                            <div class="item">
                                <div class="icon-bg-lg bg-rad-anim grdnt-yellow">
                                    <span class="ti-book"></span>
                                </div>
                                <div class="spce"></div>
                                <h5>@lang('welcome.Inventory and Stock Management.')</h5>
                                <p>@lang('welcome.Our inventory management feature')</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End feature -->

    {{-- <!-- cta -->
    <section class="cta sec-pad-lg pt-0">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-md-offset-3 text-center  wow animated fadeInUp" data-wow-duration="1s"
                    data-wow-delay=".2s">
                    <img alt="" src="image/img-art.png">
                    <div class="spce"></div>
                    <h4>@lang('welcome.30,0000+ Users')</h4>
                    <p>@lang('welcome.Exchange ideas within a transparent community of friends think consectetur adipiscing elit, sed do eiusmod tempor.')</p>
                    <div class="spce"></div>
                    <a class="btn grdnt-yellow" href="#"><span>@lang('welcome.Try for 7 days free')</span></a>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- End cta -->

    <!-- About -->
    <section class="sec-pad-lg grdnt-yellow light">
        <div class="container">
            <div class="row">
                <div class="flx-container res-center-sm align-flx-center flx-off-sm row">
                    <div class="col-sm-4 res-margin-sm wow animated fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".2s">
                        <div class="text">
                            <h3>@lang('welcome.Track time anytime from anywhere')</h3>
                            <div class="spce"></div>
                            <p>@lang('welcome.Exchange')</p>
                            <div class="spce"></div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-3 text-center wow animated fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".4s">
                        <img alt="" src="image/dashboard.png">
                        <div class="text-center grad-yellow btn-over">
                            <a class="btn-round video" href="https://www.youtube.com/watch?v=joFm0hfy-T8"><i
                                    class="fa fa-play clip-txt" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-md-4 col-md-offset-1 col-sm-4">
                        <div class="right-dir-col wow animated fadeInUp" data-wow-duration="1s" data-wow-delay=".6s">
                            <div class="list">
                                <div class="icon-md">
                                    <span class="ti-money" aria-hidden="true"></span>
                                </div>
                                <div class="text">
                                    <h5>Automatic Calculations and Accurate Billing.</h5>
                                    <p>The number of manual steps it typically takes to perform a transaction can now be
                                        reduced
                                        by using the software, thus enhancing employee productivity and performance.</p>
                                </div>
                            </div>
                            <div class="spce"></div>
                            <div class="list">
                                <div class="icon-md">
                                    <span class="ti-face-smile" aria-hidden="true"></span>
                                </div>
                                <div class="text">
                                    <h5>User Friendly</h5>
                                    <p>Designed to be used by any smartphone or computer user, making it easy
                                        to use, and requiring very basic training or self-learning.</p>
                                </div>
                            </div>
                            <div class="spce"></div>
                            <div class="list">
                                <div class="icon-md">
                                    <span class="ti-archive" aria-hidden="true"></span>
                                </div>
                                <div class="text">
                                    <h5>Daily and Periodic Profit, Sales and Product Reports.</h5>
                                    <p>The right reports can help you maintain a connection to what is going on in every
                                        department
                                        of your business without being physically present.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // -->

    {{-- <!-- Screenshot -->
    <section class="sec-pad-lg grdnt-yellow light">
        <div class="container">
            <div class="section-text text-center wow animated fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">
                <p class="meta-head">App Interface</p>
                <h3>Simple user interface</h3>
            </div>
        </div>
        <div class="screenshot wow animated fadeInUp" data-wow-duration="1.2s" data-wow-delay=".2s">
            <div class="owl-carousel screen nplr screen-loop">
                <div>
                    <img alt="" src="image/screenshot-img-1.png">
                </div>
                <div>
                    <img alt="" src="image/screenshot-img-2.png">
                </div>
                <div>
                    <img alt="" src="image/screenshot-img-3.png">
                </div>
                <div>
                    <img alt="" src="image/screenshot-img-1.png">
                </div>
                <div>
                    <img alt="" src="image/screenshot-img-2.png">
                </div>
                <div>
                    <img alt="" src="image/screenshot-img-3.png">
                </div>
            </div>
        </div>
    </section>
    <!-- End Screenshot --> --}}


    <!-- Pricing -->
    <section id="pricing" class="sec-pad-lg grad-yellow">
        <div class="container">
            <div class="row">
                <div class="row">
                    <div class="pricing wrapper">
                        <div class="section-text text-center wow animated fadeInUp" data-wow-duration="1s"
                            data-wow-delay=".2s">
                            <p class="meta-head">Pricing plans</p>
                            <h3>Extensive functionality, afforadable pricing</h3>
                        </div>
                        <div class="pricing-btn text-center wow animated fadeInUp" data-wow-duration="1.2s"
                            data-wow-delay=".2s">
                            <label class="toggler toggler--is-active" id="filt-monthly">Monthly</label>
                            <div class="toggle grdnt-yellow">
                                <input type="checkbox" id="switcher" class="check">
                                <b class="b switch"></b>
                            </div>
                            <label class="toggler" id="filt-hourly">Yearly</label>
                        </div>
                        <div class="spce"></div>
                        <div class="pricing grad-yellow text-center wow animated fadeInUp" data-wow-duration="1.4s"
                            data-wow-delay=".2s">
                            <div id="monthly" class="clearfix model">
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Basic I</h5>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 7,000</span><span
                                                            class="meta fw-300"> / month</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <p></p>
                                                <div class="pricing-feature">

                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 30.000 XAF</li>
                                                        <li>Package Fee: 87.000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>2 users max</li>
                                                        <li>200 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="pricing-table grdnt-yellow res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Basic II</h5>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 10,000</span><span
                                                            class="meta fw-300"> / month</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 30,000 XAF</li>
                                                        <li>Package Fee: 180,000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>3 users max</li>
                                                        <li>500 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow" href="#"><span>Try iT
                                                            Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Standard I</h5>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 15,000</span><span
                                                            class="meta fw-300"> / month</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 100,000 XAF</li>
                                                        <li>Package Fee: 275,000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>5 users max</li>
                                                        <li>1000 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="spce"></div>
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Standard II</h5>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 15,000</span><span
                                                            class="meta fw-300"> / month</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 100,000 XAF</li>
                                                        <li>Package Fee: 490,000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>10 users max</li>
                                                        <li>Up to 5000 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Enterprise</h5>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 60,000</span><span
                                                            class="meta fw-300"> / month</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 135,000 XAF</li>
                                                        <li>Package Fee: 885,000 XAF</li>
                                                        <li>Up to 3 sales units/shops</li>
                                                        <li>25 users max</li>
                                                        <li>Unlimited products</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Customized</h5>
                                                    <h3 class="fw-400"><span class="clip-txt">Negotiable</span><span
                                                            class="meta fw-300"></span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="hourly" class="none clearfix model">
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Basic I</h5>
                                                    <span class="clip-txt fw-20"> 24% OFF </span>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 64,000</span><span
                                                            class="meta fw-300"> / year</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 30.000 XAF</li>
                                                        <li>Package Fee: 87.000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>2 users max</li>
                                                        <li>200 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="pricing-table grdnt-yellow res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Basic II</h5>
                                                    <span class="clip-txt fw-20"> 25% OFF </span>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 90,000</span><span
                                                            class="meta fw-300"> / year</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 30,000 XAF</li>
                                                        <li>Package Fee: 180,000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>3 users max</li>
                                                        <li>500 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow" href="#"><span>Try iT
                                                            Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Standard I</h5>
                                                    <span class="clip-txt fw-20"> 28% OFF </span>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 130, 00</span><span
                                                            class="meta fw-300"> / year</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 100,000 XAF</li>
                                                        <li>Package Fee: 275,000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>5 users max</li>
                                                        <li>1000 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="spce"></div>
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Standard II</h5>
                                                    <span class="clip-txt fw-20"> 28% OFF </span>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 90,000</span><span
                                                            class="meta fw-300"> / year</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 100,000 XAF</li>
                                                        <li>Package Fee: 480,000 XAF</li>
                                                        <li>One shop</li>
                                                        <li>10 users max</li>
                                                        <li>Up to 5000 products max</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="pricing-table bg-gray res-margin-sm">
                                        <div class="inner">
                                            <div class="pricing-header">
                                                <div class="main-pricing">
                                                    <h5>FM Enterprise</h5>
                                                    <span class="clip-txt fw-20"> 30% OFF </span>
                                                    <h3 class="fw-400"><span class="clip-txt">XAF 504,000</span><span
                                                            class="meta fw-300"> / year</span></h3>
                                                </div>
                                            </div>
                                            <div class="pricing-content">
                                                <div class="pricing-feature">
                                                    <ul>
                                                        <li>Installation & And
                                                            Training Cost: 135,000 XAF</li>
                                                        <li>Package Fee: 885,000 XAF</li>
                                                        <li>Up to 3 sales units/shops</li>
                                                        <li>25 users max</li>
                                                        <li>Unlimited products</li>
                                                        <li>Including
                                                            monthly financial
                                                            reporting.</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="pricing-footer">
                                                <div class="pricing-footer grad-prple">
                                                    <a class="btn grdnt-yellow fill" href="#"><span
                                                            class="clip-txt">Try iT Now</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Pricing -->

    <!-- Testimonial -->
    <!-- <section class="sec-pad-lg pt-0">
        <div class="container">
            <div class="row">
                <div class="row">
                    <div class="col-md-5 wow animated fadeInUp res-margin" data-wow-duration="1s"
                        data-wow-delay=".2s">
                        <p class="meta-head">Users Testimonial</p>
                        <h3>What our users say about us</h3>
                    </div>
                    <div class="owl-carousel grad-yellow col-md-7 quote wow animated fadeInUp"
                        data-wow-duration="1.2s" data-wow-delay=".2s">
                        <div class="quote-item">
                            <div class="quote-text bg-gray">
                                <div class="rating">
                                    <ul class="rating-list">
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li>
                                            <p>(5)</p>
                                        </li>
                                    </ul>
                                </div>
                                <p>“Very versatile. Seems like you can build most of the stuff out of the box.Very
                                    thoughtful”</p>
                                <div class="spce"></div>
                                <div class="profile clearfix">
                                    <h6 class="heading">Roger Bentham</h6>
                                    <p>Manager</p>
                                </div>
                            </div>
                            <div class="profile-img"><img alt="" src="image/profile-img.jpg"></div>
                        </div>
                        <div class="quote-item">
                            <div class="quote-text bg-gray">
                                <div class="rating">
                                    <ul class="rating-list">
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li>
                                            <p>(5)</p>
                                        </li>
                                    </ul>
                                </div>
                                <p>“It's the best theme I've ever purchased.Excellent and easy code, excellent design.”
                                </p>
                                <div class="spce"></div>
                                <div class="profile clearfix">
                                    <h6 class="heading">Roger Bentham</h6>
                                    <p>Manager</p>
                                </div>
                            </div>
                            <div class="profile-img"><img alt="" src="image/profile-img-2.jpg"></div>
                        </div>
                        <div class="quote-item">
                            <div class="quote-text bg-gray">
                                <div class="rating">
                                    <ul class="rating-list">
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li>
                                            <p>(5)</p>
                                        </li>
                                    </ul>
                                </div>
                                <p>“It’s well designed, easy to use and very flexible without being bloated.Great value
                                    for money”</p>
                                <div class="spce"></div>
                                <div class="profile clearfix">
                                    <h6 class="heading">Roger Bentham</h6>
                                    <p>Manager</p>
                                </div>
                            </div>
                            <div class="profile-img"><img alt="" src="image/profile-img-3.jpg"></div>
                        </div>
                        <div class="quote-item">
                            <div class="quote-text bg-gray">
                                <div class="rating">
                                    <ul class="rating-list">
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                        <li>
                                            <p>(5)</p>
                                        </li>
                                    </ul>
                                </div>
                                <p>“I was shocked and happy at the same time to be able to sit in the house and see how business was going, to know how much had been sold and the exact quantities of what was left in my shop.”</p>
                                <div class="spce"></div>
                                <div class="profile clearfix">
                                    <h6 class="heading">Becky</h6>
                                    <p>Convenience store owner</p>
                                </div>
                            </div>
                            <div class="profile-img"><img alt="" src="image/profile-img-3.jpg"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- End testimonial -->

    <!-- download-section -->
    <section class="grdnt-yellow">
        <div class="parallax-bg sec-pad-lg cta" style='background-image: url("image/bg-parallax-4.png")'
            data-stellar-background-ratio="0.5">
            <div class="container">
                <div class="row">
                    <div class="light grad-yellow wow animated fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">
                        <h3>Get it now</h3>
                        <p class="large">Works on all devices</p>
                        <div class="btn-holder">
                            <div class="btn-holder">
                                <a href="#"><img alt="" src="image/is-badge.png"></a>
                                <a href="#"><img alt="" src="image/an-badge.png"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End download-section -->

    {{-- <!--Blog  -->
    <section class="sec-pad-lg">
        <div class="container">
            <div class="row">
                <div class="section-text text-center wow animated fadeInUp" data-wow-duration="1s"
                    data-wow-delay=".2s">
                    <p class="meta-head">latest News</p>
                    <h3>Our latest news</h3>
                </div>
                <div class="post row grad-yellow wow animated fadeInUp" data-wow-duration="1.2s"
                    data-wow-delay=".2s">
                    <div class="col-md-4 res-margin">
                        <div class="post-col">
                            <a href="#"><img alt="" src="image/blog-img-1.jpg"></a>
                            <div class="post-content grad-yellow">
                                <div class="spce md"></div>
                                <ul class="post-meta clearfix">
                                    <li>Jan 20, 2020</li>
                                    <li>
                                        <a href="#"><i class="fa fa-heart-o" aria-hidden="true"></i>112</a>
                                    </li>
                                    <li>
                                        <a href=""><i class="fa fa-comment-o" aria-hidden="true"></i>22</a>
                                    </li>
                                </ul>
                                <div class="post-text">
                                    <a href="#">
                                        <h5>Keep it simple and beautiful, fun and functional</h5>
                                        <p>Best landing for your app showcase Follow other investors, discover companies
                                            to believe in.</p>
                                    </a>
                                </div>
                                <a class="btn grdnt-yellow fill" href="#"><span class="clip-txt">Read
                                        More</span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 res-margin">
                        <div class="post-col grad-blue">
                            <a href="#"><img alt="" src="image/blog-img-2.jpg"></a>
                            <div class="post-content">
                                <div class="spce md"></div>
                                <ul class="post-meta clearfix">
                                    <li>Jan 20, 2020</li>
                                    <li>
                                        <a href="#"><i class="fa fa-heart-o" aria-hidden="true"></i>112</a>
                                    </li>
                                    <li>
                                        <a href=""><i class="fa fa-comment-o" aria-hidden="true"></i>22</a>
                                    </li>
                                </ul>
                                <div class="post-text">
                                    <a href="#">
                                        <h5>Keep it simple and beautiful, fun and functional</h5>
                                        <p>Best landing for your app showcase Follow other investors, discover companies
                                            to believe in.</p>
                                    </a>
                                </div>
                                <a class="btn grdnt-yellow fill" href="#"><span class="clip-txt">Read
                                        More</span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 res-margin">
                        <div class="post-col grad-blue">
                            <a href="#"><img alt="" src="image/blog-img-3.jpg"></a>
                            <div class="post-content">
                                <div class="spce md"></div>
                                <ul class="post-meta clearfix">
                                    <li>Jan 20, 2020</li>
                                    <li>
                                        <a href="#"><i class="fa fa-heart-o" aria-hidden="true"></i>112</a>
                                    </li>
                                    <li>
                                        <a href=""><i class="fa fa-comment-o" aria-hidden="true"></i>22</a>
                                    </li>
                                </ul>
                                <div class="post-text">
                                    <a href="#">
                                        <h5>Keep it simple and beautiful, fun and functional</h5>
                                        <p>Best landing for your app showcase Follow other investors, discover companies
                                            to believe in.</p>
                                    </a>
                                </div>
                                <a class="btn grdnt-yellow fill" href="#"><span class="clip-txt">Read
                                        More</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End blog --> --}}

    <!-- FAQS-->
    <section class="sec-pad-lg pt-0 grad-yellow bg-memphis">
        <div class="container">
            <div class="row">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <div class="faq-wrapper clearfix">
                            <div class="res-margin wow animated fadeInUp" data-wow-duration="1s"
                                data-wow-delay=".2s">
                                <div class="section-text text-center">
                                    <h4>Frequently asked quetions</h4>
                                </div>
                            </div>
                            <div class="col-md-7 col-sm-7 faq wow animated fadeInUp" data-wow-duration="1.2s"
                                data-wow-delay=".2s">
                                <div class="panel-group res-margin" id="accordion" role="tablist"
                                    aria-multiselectable="true">
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingOne">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseOne" aria-expanded="true"
                                                    aria-controls="collapseOne" class="">
                                                    <i class="more-less glyphicon glyphicon-minus"></i>
                                                    What is Financial Master?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel"
                                            aria-labelledby="headingOne">
                                            <div class="panel-body">
                                                <p>Financial Master is a retail management system (basic accounting, inventory management, point of sales, reporting)</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingTwo">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseTwo" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    What type of businesses can use Financial Master?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingTwo">
                                            <div class="panel-body">
                                                <p>Financial Master is designed for small and medium sized businesses and organizations 
                                                    to enable them achieve proper financial recording, speed up report generation, 
                                                    perform accurate calculations, and experience seamless stock management and present 
                                                    different types of reports in real- time.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseThree" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    Can I have different employees perform different roles?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseThree" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>Unless you are a one-person operation, chances are, you will have multiple 
                                                    people working in your shop account. The software allows you to create a 
                                                    user for each of them with different roles or tasks to perform so that you 
                                                    can track transactions every person makes. This feature ultimately allows 
                                                    you to set sales goals. The system equally allows you to password protect each user.</p>
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseFour" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    How can a sales and inventory software benefit my business?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseFour" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>By implementing a sales and inventory software, you can experience several advantages.
                                                     These include improved efficiency in managing stock levels, accurate forecasting of
                                                      demand, faster order processing, reduced manual errors, enhanced customer satisfaction 
                                                      through timely deliveries, and better overall control over your business operations.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseFive" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    Is the software user-friendly/ Do I need technical expertise to use it?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseFive" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>The software is designed to be used by any smartphone or computer user – making it easy to use,
                                                     and requiring very basic training or self-learning.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseSix" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    Is there customer support available?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseSix" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>We understand that technical issues or questions may arise during 
                                                    your journey with our software. That is why we provide dedicated 
                                                    customer support to address any concerns promptly. Our team is just 
                                                    a phone call or email away!</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseSeven" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    How secure is my data in the system?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseSeven" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>Data security is our top priority! Our software employs robust encryption 
                                                    protocols to safeguard your sensitive business information. Regular backups 
                                                    and secure cloud storage ensure that your data is protected from loss or unauthorized access.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseEight" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    Can I customize the software according to my business needs?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseEight" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>We are constantly upgrading our software and as such new features 
                                                    that meet the needs of your business can be requested for and our 
                                                    team will be available to satisfy you.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseNine" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    What kind of extra support/services do you provide?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseNine" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>In addition to the software, our team offers multiple hands-on services 
                                                    to give your business or organization a complete and seamless performance 
                                                    and management, at costs that are highly tailored to suit your budget. 
                                                    These services include Periodic Inventory, tax declarations, accounting as a service, 
                                                    financial management as a service, business management as a service, customized software solutions.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseTen" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    Is the software suitable for my industry or business size?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseTen" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>Financial Master is designed for small and medium sized businesses and 
                                                    organizations to enable them achieve proper financial recording but we 
                                                    will be happy to provide a customized software solution (ERP solution) 
                                                    that suits your business.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="headingThree">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseEleven" aria-expanded="true"
                                                    aria-controls="collapseOne" class="collapsed">
                                                    <i class="more-less glyphicon glyphicon-plus"></i>
                                                    Can I try the software before purchasing?
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseEleven" class="panel-collapse collapse" role="tabpanel"
                                            aria-labelledby="headingThree">
                                            <div class="panel-body">
                                                <p>Yes, you can have a one-month trial of the software, during which we will 
                                                    be available to answer any of your questions.</p>
                                            </div>
                                        </div>
                                    </div>
                                   
                                  
                                </div>
                            </div>
                            <div class="col-md-4 col-md-offset-1 col-sm-5">
                                <img alt="" src="image/img-faq.png">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  -->


    <!-- Contact-->
    <section class="sec-pad-lg pt-0 grad-yellow">
        <div class="container">
            <div class="row">
                <div class="section-text text-center wow animated fadeInUp" data-wow-duration="1s"
                    data-wow-delay=".2s">
                    <p class="meta-head">Contact with us</p>
                    <h3>Please contact us using the information below</h3>
                </div>
                <div class="row">
                    <div class="col-md-10 col-md-offset-1  wow animated fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".2s">
                        <div class="row">
                            <div class="col-md-5 col-sm-5 res-margin">
                                <ul class="grad-blue right-dir-col">
                                    <li>
                                        <span class="icon-sm clip-txt">
                                            <i class="ti-map"></i>
                                        </span>
                                        <div class="text">
                                            <h6>Address</h6>
                                            Moki’s garage, Great Soppo <br> Buea, Southwest Region <br> Cameroon
                                        </div>
                                        <div class="spce"></div>
                                    </li>
                                    <li>
                                        <span class="icon-sm clip-txt">
                                            <i class="ti-mobile"></i>
                                        </span>
                                        <div class="text">
                                            <h6>Phone</h6> +237 678 280 955 <br> +237 676 667 376
                                        </div>
                                        <div class="spce"></div>
                                    </li>
                                    {{-- <li>
                                        <span class="icon-sm clip-txt">
                                            <i class="ti-email"></i>
                                        </span>
                                        <div class="text">
                                            <h6>Mail</h6>info@sozoempire.com <br> financialmaster@sozoempire.com
                                        </div>
                                    </li> --}}
                                </ul>

                            </div>
                            <div class="col-md-7 col-sm-7">
                                <div class="bg-gray contact-form pd-30">
                                    <h5>Request Contact</h5>
                                    <div class="spce"></div>
                                    <form id="contact-form" class="custom-form" method="post" action="contact.php"
                                        role="form">
                                        <div class="messages"></div>
                                        <div class="controls">
                                            <div class="form-group">
                                                <input id="form_name" type="text" name="name"
                                                    class="form-control" placeholder="Enter your name *"
                                                    required="required" data-error="Name is required.">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                            <div class="form-group">
                                                <input id="form_email" type="email" name="email"
                                                    class="form-control" placeholder="Enter your email *"
                                                    required="required" data-error="Valid email is required.">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                            <div class="form-group">
                                                <textarea id="form_message" name="message" class="form-control" placeholder="Message*" rows="4"
                                                    required="required" data-error="Please,leave us a message."></textarea>
                                                <div class="help-block with-errors"></div>
                                            </div>
                                            <input type="submit" class="btn grdnt-yellow" value="Send Message">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  -->

    <!--Footer  -->
    <footer class="footer-wrapper pb-0 grdnt-yellow sec-pad light">
        <div class="container footer-content">
            <div class="row">
                <div class="subscribe-box flx-container align-flx-center flx-off-sm">
                    <div class="col-md-6 res-margin">
                        <h4 class="heading">Subscribe Newsletter</h4>
                    </div>
                    <div class="col-md-6">
                        <div class="sub-input subscribe custom-form animated wow fadeInUp" data-wow-delay=".1s">
                            <form class="mailchimp custom-form">
                                <div class="form-group">
                                    <input type="email" name="subscribe" id="subscriber-email"
                                        placeholder="Enter your Email" class="form-control">
                                </div>
                                <button type="submit" id="subscribe-button"
                                    class="btn grdnt-purple">Subscribe</button>
                            </form>
                            <div class="text-center light result-box">
                                <h5 class="subscription-success"> </h5>
                                <h5 class="subscription-error"> </h5>
                                <label class="subscription-label" for="subscriber-email"></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row footer-widget">
                    <div class="col-md-3 col-sm-6 res-margin">
                        <a class="navbar-brand" href="{{ route('home') }}"><img alt=""
                                src="image/logo.png"></a>
                        <div class="spce"></div>
                        <p>Best accounting software for small businesses and organizations.</p>
                    </div>
                    {{-- <div class="col-md-2 col-sm-6 col-md-offset-1 res-margin">
                        <h6>Useful Links</h6>
                        <div class="spce"></div>
                        <ul>
                            <li><a href="#">About</a></li>
                            <li><a href="#">Our Team</a></li>
                            <li><a href="#">Company</a></li>

                        </ul>
                    </div> --}}
                    {{-- <div class="col-md-3 col-sm-6 res-margin">
                        <h6>Support</h6>
                        <div class="spce"></div>
                        <ul>
                            <li><a href="#">Features</a></li>
                            <li><a href="#">API</a></li>
                            <li><a href="#">Customers</a></li>

                        </ul>
                    </div> --}}
                    <div class="col-md-3 col-sm-6">
                        <h6>Follow Us</h6>
                        <div class="spce"></div>
                        <ul class="social-holder light">
                            <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-google" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="spce md"></div>
                <div class="spce"></div>
                <div class="copyright text-center light">
                    <footer class="footer footer-alt">
                        &copy;
                        <script>
                            var CurrentYear = new Date().getFullYear();
                            document.write(CurrentYear)
                        </script> Sozo Empire Ltd. All Rights Reserved.
                    </footer>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- script -->
      <!-- Start of HubSpot Embed Code -->
    <script type="text/javascript" id="hs-script-loader" async defer src="//js-eu1.hs-scripts.com/143874535.js"></script>
    <!-- End of HubSpot Embed Code -->
    <script src="{{ url('/js/vendor.bundle.js') }}"></script>
    <script src="{{ url('/js/script.js') }}"></script>
    <script src="{{ asset('/sw.js') }}"></script>
    <script>
        if (!navigator.serviceWorker.controller) {
            navigator.serviceWorker.register("/sw.js").then(function(reg) {

            });
        }
    </script>

</body>

</html>
