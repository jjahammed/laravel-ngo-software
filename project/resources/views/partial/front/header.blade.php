
	
	
	<header class="header2">
        <div class="container">
            <div class="header-border2">
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-7 col-sm-12">
                        <div class="header-date2 notranslate">
                            <i class="las la-map-marker"></i> <span id="HeaderLocation">ঢাকা</span> <i class="lar la-calendar-minus"></i> 
                                                                                                      
<span id="Clock"></span> | <span id="Date"></span> <span id="HeaderLangLabel">বঙ্গাব্দ</span>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-5 col-sm-12">
                        <div class="header2-social">
					@foreach ($social_links->sortBy('id') as $social_link)
                                                                                                    <a href="{{ $social_link->link}}" target="_blank" title="{{$social_link->name}}"><i class="{{ \App\Models\SocialLink::resolveIcon($social_link->icon, $social_link->name) }}"></i> </a>
										@endforeach															
                                                            
                        </div>
                    </div>
                </div>

            </div>

                <div class="hader2-logoBanner">
                    <div class="row">
                        <div class="col-lg-4 col-md-4">
							@php
								Session::has('language') ? $lid=Session::get('language') : $lid = ($default_language->id ?? 1)
							@endphp
							
							@php
								$header_footer_logo = d_logo($lid);
							@endphp

                            <div class="logo2">
                              <a href="{{route('frontend.index')}}"> <img src="{{asset('assets/images/logo/'.$gs->logo)}}" alt="Songbad71"> </a>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-8">
                            <div class="banner2">
                                      {!! site_ad_html($gs, 'horizontal_adds1') !!}
                                         
                            </div>
                        </div>
                    </div>
                </div>

          
        </div>
    </header>

       

                    <!--=========ThemesBazar==============
                        Menu-section-Start
                    =============ThemesBazar=============-->           
        <div class="menu-section" id="myHeader">
            <div class="container">
                <div class="row">
                    <div class="col-lg-11 col-md-11">
                        <div class="mobile_logo">
                            <a href="{{route('frontend.index')}}"> <img src="{{asset('assets/images/logo/'.$gs->footer_logo)}}" alt="Songbad71"> </a>
                        </div>
                        <div class="stellarnav">
                            <ul>
                                @foreach ($categories as $category)
								 @if ($loop->first)
								  <li class="active"><a href="{{ route('frontend.index')}}"> <i class="las la-home"></i> {{$category->title}}</a></li>
								  @endif
								  
								  
								    
								  
                               @if ($category->child()->count() > 0)
								<li><a href="{{ route('frontend.category',$category->slug)}}" >{{$category->title}}</a>
									   <ul>
									   @foreach ($category->child as $child)
                                        <li><a href="{{ route('frontend.postBySubcategory.details',[$category->slug,$child->slug])}}" data-tab="
											#{{$child->id}}">{{$child->title}}</a></li>	
                            				@endforeach						
                                        </ul>
                                       </li>

										
					@else
					@if ($loop->first)
					@else 
										  <li><a href="{{ route('frontend.category',$category->slug)}}" >{{$category->title}}</a></li>
										
             @endif
				@endif
			@endforeach

            @if ((int) ($gs->is_epaper ?? 0) === 1 && !empty($gs->epaper_link))
                <li>
                    <a href="{{ $gs->epaper_link }}" target="_blank" rel="noopener noreferrer">
                        <i class="las la-newspaper"></i> ইপেপার
                    </a>
                </li>
            @endif

            <li class="notranslate menu-lang-switcher">
                <a href="javascript:void(0)"><i class="las la-language"></i> <span class="lang-menu-label">ভাষা</span></a>
                <ul>
                    <li><a href="javascript:void(0)" data-site-lang="bn">বাংলা</a></li>
                    <li><a href="javascript:void(0)" data-site-lang="en">English</a></li>
                </ul>
            </li>

	
							</ul>
							
							
							
							
							
							
							
							
                        </div><!-- .stellarnav -->
                    </div>
                    
                    <div class="col-lg-1 col-md-1">
                        <div id="wrapper">
                            <div class="menuIcon">
                            ‍<span>  </span> 
                                <div class="circle icon">
                                        
                                    </div>
                            </div>
                        </div>


                    </div>         
                    
                    
                </div>

            

            </div>
            
        </div>

                    <!--==========ThemesBazar=============
                        Menu-section-End
                    ==============ThemesBazar============-->
