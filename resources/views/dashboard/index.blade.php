@extends('layouts.app')

@section('dashboard')
<div class="conatiner-fluid content-inner mt-n5 py-0">
<div class="row">
   <div class="col-md-12 col-lg-12">
      <div class="row row-cols-1">
         <div class="overflow-hidden d-slider1 ">
            <ul  class="p-0 m-0 mb-2 swiper-wrapper list-inline">
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="700">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-01" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="90" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">
                              @if($role === 'admin')
                                 Today's Profit
                              @elseif($role === 'kasir')
                                 Today's Sales
                              @else
                                 Low Stock
                              @endif
                           </p>
                           <h4 class="counter">
                              @if($role === 'admin')
                                 ${{ number_format($summary['todayProfit'], 2) }}
                              @elseif($role === 'kasir')
                                 ${{ number_format($summary['todaySales'], 2) }}
                              @else
                                 {{ $summary['lowStock'] }}
                              @endif
                           </h4>
                        </div>
                     </div>
                  </div>
               </li>
               
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="800">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-02" class="text-center circle-progress-01 circle-progress circle-progress-info" data-min-value="0" data-max-value="100" data-value="80" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24" viewBox="0 0 24 24">
                              <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">Total Profit</p>
                           <h4 class="counter">${{ number_format($summary['profit'], 2) }}</h4>
                        </div>
                     </div>
                  </div>
               </li>
               
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="900">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-03" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="70" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24" viewBox="0 0 24 24">
                              <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">Total Cash</p>
                           <h4 class="counter">${{ number_format($summary['cash'], 2) }}</h4>
                        </div>
                     </div>
                  </div>
               </li>
               
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1000">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-04" class="text-center circle-progress-01 circle-progress circle-progress-info" data-min-value="0" data-max-value="100" data-value="60" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24px"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">
                              @if($role === 'admin')
                                 Users
                              @elseif($role === 'kasir')
                                 Today's Transactions
                              @else
                                 Categories
                              @endif
                           </p>
                           <h4 class="counter">
                              @if($role === 'admin')
                                 {{ $summary['users'] }}
                              @elseif($role === 'kasir')
                                 {{ $summary['todayTransactions'] }}
                              @else
                                 {{ $summary['categories'] }}
                              @endif
                           </h4>
                        </div>
                     </div>
                  </div>
               </li>
               
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1100">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-05" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="50" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24px"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M5,17.59L15.59,7H9V5H19V15H17V8.41L6.41,19L5,17.59Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">
                              @if($role === 'admin')
                                 Products
                              @elseif($role === 'kasir')
                                 Customers
                              @else
                                 Stock Opname
                              @endif
                           </p>
                           <h4 class="counter">
                              @if($role === 'admin')
                                 {{ $products }}
                              @elseif($role === 'kasir')
                                 {{ $customers }}
                              @else
                                 {{ $summary['stockOpname'] }}
                              @endif
                           </h4>
                        </div>
                     </div>
                  </div>
               </li>
               
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1200">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-06" class="text-center circle-progress-01 circle-progress circle-progress-info" data-min-value="0" data-max-value="100" data-value="40" data-type="percent">
                           <svg class="card-slie-arrow icon-24" width="24" viewBox="0 0 24 24">
                              <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">
                              @if($role === 'admin')
                                 Suppliers
                              @elseif($role === 'kasir')
                                 Purchases
                              @else
                                 Adjustments
                              @endif
                           </p>
                           <h4 class="counter">
                              @if($role === 'admin')
                                 {{ $suppliers }}
                              @elseif($role === 'kasir')
                                 {{ $purchases }}
                              @else
                                 {{ $summary['adjustments'] }}
                              @endif
                           </h4>
                        </div>
                     </div>
                  </div>
               </li>
               
               <li class="swiper-slide card card-slide" data-aos="fade-up" data-aos-delay="1300">
                  <div class="card-body">
                     <div class="progress-widget">
                        <div id="circle-progress-07" class="text-center circle-progress-01 circle-progress circle-progress-primary" data-min-value="0" data-max-value="100" data-value="30" data-type="percent">
                           <svg class="card-slie-arrow icon-24 " width="24" viewBox="0 0 24 24">
                              <path fill="currentColor" d="M19,6.41L17.59,5L7,15.59V9H5V19H15V17H8.41L19,6.41Z" />
                           </svg>
                        </div>
                        <div class="progress-detail">
                           <p  class="mb-2">
                              @if($role === 'admin')
                                 Transactions
                              @elseif($role === 'kasir')
                                 Recent Transactions
                              @else
                                 Low Stock Products
                              @endif
                           </p>
                           <h4 class="counter">
                              @if($role === 'admin')
                                 {{ $transactions }}
                              @elseif($role === 'kasir')
                                 {{ count($summary['recentTransactions']) }}
                              @else
                                 {{ count($summary['lowStockProducts']) }}
                              @endif
                           </h4>
                        </div>
                     </div>
                  </div>
               </li>
            </ul>
            <div class="swiper-button swiper-button-next"></div>
            <div class="swiper-button swiper-button-prev"></div>
         </div>
      </div>
   </div>

   @if($role === 'admin')
      <!-- Dashboard Admin -->
      <div class="col-md-12 col-lg-8">
         <div class="row">
            <div class="col-md-12">
               <div class="card" data-aos="fade-up" data-aos-delay="800">
                  <div class="flex-wrap card-header d-flex justify-content-between align-items-center">
                     <div class="header-title">
                        <h4 class="card-title">${{ number_format($summary['profit'], 2) }}</h4>
                        <p class="mb-0">Gross Profit</p>          
                     </div>
                     <div class="d-flex align-items-center align-self-center">
                        <div class="d-flex align-items-center text-primary">
                           <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                              <g>
                                 <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                              </g>
                           </svg>
                           <div class="ms-2">
                              <span class="text-gray">Profit</span>
                           </div>
                        </div>
                        <div class="d-flex align-items-center ms-3 text-info">
                           <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                              <g>
                                 <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                              </g>
                           </svg>
                           <div class="ms-2">
                              <span class="text-gray">Loss</span>
                           </div>
                        </div>
                     </div>
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton22" data-bs-toggle="dropdown" aria-expanded="false">
                        This Week
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton22">
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                           <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div id="d-main" class="d-main"></div>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-xl-6">
               <div class="card" data-aos="fade-up" data-aos-delay="900">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="card-title">Earnings</h4>            
                     </div>   
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                           This Week
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                           <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="flex-wrap d-flex align-items-center justify-content-between">
                        <div id="myChart" class="col-md-8 col-lg-8 myChart"></div>
                        <div class="d-grid gap col-md-4 col-lg-4">
                           <div class="d-flex align-items-start">
                              <svg class="mt-2 icon-14" xmlns="http://www.w3.org/2000/svg" width="14" viewBox="0 0 24 24" fill="#3a57e8">
                                 <g>
                                    <circle cx="12" cy="12" r="8" fill="#3a57e8"></circle>
                                 </g>
                              </svg>
                              <div class="ms-3">
                                 <span class="text-gray">Products</span>
                                 <h6>{{ $products }}</h6>
                              </div>
                           </div>
                           <div class="d-flex align-items-start">
                              <svg class="mt-2 icon-14" xmlns="http://www.w3.org/2000/svg" width="14" viewBox="0 0 24 24" fill="#4bc7d2">
                                 <g>
                                    <circle cx="12" cy="12" r="8" fill="#4bc7d2"></circle>
                                 </g>
                              </svg>
                              <div class="ms-3">
                                 <span class="text-gray">Categories</span>
                                 <h6>{{ $categories ?? 0 }}</h6>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-xl-6">
               <div class="card" data-aos="fade-up" data-aos-delay="1000">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="card-title">Users Overview</h4>            
                     </div>
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-expanded="false">
                           This Week
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton3">
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                           <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div id="d-activity" class="d-activity"></div>
                  </div>
               </div>
            </div>         
            <div class="col-md-12 col-lg-12">
               <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="mb-2 card-title">System Overview</h4>
                        <p class="mb-0">
                           <svg class ="me-2 text-primary icon-24" width="24"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z" />
                           </svg>
                           {{ $summary['users'] }} active users
                        </p>            
                     </div>
                  </div>
                  <div class="p-0 card-body">
                     <div class="mt-4 table-responsive">
                        <table id="basic-table" class="table mb-0 table-striped" role="grid">
                           <thead>
                              <tr>
                                 <th>ROLE</th>
                                 <th>COUNT</th>
                                 <th>PERCENTAGE</th>
                                 <th>STATUS</th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td>
                                    <div class="d-flex align-items-center">
                                       <div class="rounded bg-soft-primary img-fluid avatar-40 me-3 d-flex align-items-center justify-content-center">
                                          <span class="text-primary fw-bold">A</span>
                                       </div>
                                       <h6>Admin</h6>
                                    </div>
                                 </td>
                                 <td>{{ $summary['adminCount'] ?? 1 }}</td>
                                 <td>
                                    <div class="mb-2 d-flex align-items-center">
                                       <h6>20%</h6>
                                    </div>
                                    <div class="shadow-none progress bg-soft-primary w-100" style="height: 4px">
                                       <div class="progress-bar bg-primary" data-toggle="progress-bar" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                                 <td><span class="badge bg-success">Active</span></td>
                              </tr>
                              <tr>
                                 <td>
                                    <div class="d-flex align-items-center">
                                       <div class="rounded bg-soft-info img-fluid avatar-40 me-3 d-flex align-items-center justify-content-center">
                                          <span class="text-info fw-bold">K</span>
                                       </div>
                                       <h6>Kasir</h6>
                                    </div>
                                 </td>
                                 <td>{{ $summary['kasirCount'] ?? 3 }}</td>
                                 <td>
                                    <div class="mb-2 d-flex align-items-center">
                                       <h6>60%</h6>
                                    </div>
                                    <div class="shadow-none progress bg-soft-info w-100" style="height: 4px">
                                       <div class="progress-bar bg-info" data-toggle="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                                 <td><span class="badge bg-success">Active</span></td>
                              </tr>
                              <tr>
                                 <td>
                                    <div class="d-flex align-items-center">
                                       <div class="rounded bg-soft-warning img-fluid avatar-40 me-3 d-flex align-items-center justify-content-center">
                                          <span class="text-warning fw-bold">G</span>
                                       </div>
                                       <h6>Gudang</h6>
                                    </div>
                                 </td>
                                 <td>{{ $summary['gudangCount'] ?? 2 }}</td>
                                 <td>
                                    <div class="mb-2 d-flex align-items-center">
                                       <h6>20%</h6>
                                    </div>
                                    <div class="shadow-none progress bg-soft-warning w-100" style="height: 4px">
                                       <div class="progress-bar bg-warning" data-toggle="progress-bar" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                                 <td><span class="badge bg-success">Active</span></td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="col-md-12 col-lg-4">
         <div class="row">
            <div class="col-md-12 col-lg-12">
               <div class="card credit-card-widget" data-aos="fade-up" data-aos-delay="900">
                  <div class="pb-4 border-0 card-header">
                     <div class="p-4 border border-white rounded primary-gradient-card">
                        <div class="d-flex justify-content-between align-items-center">
                           <div>
                              <h5 class="font-weight-bold">SYSTEM </h5>
                              <P class="mb-0">ADMIN ACCOUNT</P>  
                           </div>
                           <div class="master-card-content">
                              <svg class="master-card-1 icon-60" width="60"  viewBox="0 0 24 24">
                                 <path fill="#ffffff" d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                              </svg>
                              <svg class="master-card-2 icon-60" width="60"  viewBox="0 0 24 24">
                                 <path fill="#ffffff" d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                              </svg>
                           </div>
                        </div>
                        <div class="my-4">
                           <div class="card-number">
                              <span class="fs-5 me-2">ADMIN</span>
                              <span class="fs-5 me-2">****</span>
                              <span class="fs-5 me-2">****</span>
                              <span class="fs-5">{{ $user->id }}</span>
                           </div>
                        </div>
                        <div class="mb-2 d-flex align-items-center justify-content-between">
                           <p class="mb-0">System Admin</p>
                           <p class="mb-0">Since</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                           <h6>{{ $user->name }}</h6>
                           <h6 class="ms-5">{{ $user->created_at->format('m/y') }}</h6>
                        </div>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="flex-wrap mb-4 d-flex align-itmes-center justify-content-between">
                        <div class="d-flex align-itmes-center me-0 me-md-4">
                           <div>
                              <div class="p-3 mb-2 rounded bg-soft-primary">
                                 <svg class="icon-20"  width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M16.9303 7C16.9621 6.92913 16.977 6.85189 16.9739 6.77432H17C16.8882 4.10591 14.6849 2 12.0049 2C9.325 2 7.12172 4.10591 7.00989 6.77432C6.9967 6.84898 6.9967 6.92535 7.00989 7H6.93171C5.65022 7 4.28034 7.84597 3.88264 10.1201L3.1049 16.3147C2.46858 20.8629 4.81062 22 7.86853 22H16.1585C19.2075 22 21.4789 20.3535 20.9133 16.3147L20.1444 10.1201C19.676 7.90964 18.3503 7 17.0865 7H16.9303ZM15.4932 7C15.4654 6.92794 15.4506 6.85153 15.4497 6.77432C15.4497 4.85682 13.8899 3.30238 11.9657 3.30238C10.0416 3.30238 8.48184 4.85682 8.48184 6.77432C8.49502 6.84898 8.49502 6.92535 8.48184 7H15.4932ZM9.097 12.1486C8.60889 12.1486 8.21321 11.7413 8.21321 11.2389C8.21321 10.7366 8.60889 10.3293 9.097 10.3293C9.5851 10.3293 9.98079 10.7366 9.98079 11.2389C9.98079 11.7413 9.5851 12.1486 9.097 12.1486ZM14.002 11.2389C14.002 11.7413 14.3977 12.1486 14.8858 12.1486C15.3739 12.1486 15.7696 11.7413 15.7696 11.2389C15.7696 10.7366 15.3739 10.3293 14.8858 10.3293C14.3977 10.3293 14.002 10.7366 14.002 11.2389Z" fill="currentColor"></path>                                            
                                 </svg>
                              </div>
                           </div>
                           <div class="ms-3">
                              <h5>{{ $products }}</h5>
                              <small class="mb-0">Products</small>
                           </div>
                        </div>
                        <div class="d-flex align-itmes-center">
                           <div>
                              <div class="p-3 mb-2 rounded bg-soft-info">
                                 <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.1213 11.2331H16.8891C17.3088 11.2331 17.6386 10.8861 17.6386 10.4677C17.6386 10.0391 17.3088 9.70236 16.8891 9.70236H14.1213C13.7016 9.70236 13.3719 10.0391 13.3719 10.4677C13.3719 10.8861 13.7016 11.2331 14.1213 11.2331ZM20.1766 5.92749C20.7861 5.92749 21.1858 6.1418 21.5855 6.61123C21.9852 7.08067 22.0551 7.7542 21.9652 8.36549L21.0159 15.06C20.8361 16.3469 19.7569 17.2949 18.4879 17.2949H7.58639C6.25742 17.2949 5.15828 16.255 5.04837 14.908L4.12908 3.7834L2.62026 3.51807C2.22057 3.44664 1.94079 3.04864 2.01073 2.64043C2.08068 2.22305 2.47038 1.94649 2.88006 2.00874L5.2632 2.3751C5.60293 2.43735 5.85274 2.72207 5.88272 3.06905L6.07257 5.35499C6.10254 5.68257 6.36234 5.92749 6.68209 5.92749H20.1766ZM7.42631 18.9079C6.58697 18.9079 5.9075 19.6018 5.9075 20.459C5.9075 21.3061 6.58697 22 7.42631 22C8.25567 22 8.93514 21.3061 8.93514 20.459C8.93514 19.6018 8.25567 18.9079 7.42631 18.9079ZM18.6676 18.9079C17.8282 18.9079 17.1487 19.6018 17.1487 20.459C17.1487 21.3061 17.8282 22 18.6676 22C19.4969 22 20.1764 21.3061 20.1764 20.459C20.1764 19.6018 19.4969 18.9079 18.6676 18.9079Z" fill="currentColor"></path>                                            
                                 </svg>                                        
                              </div>
                           </div>
                           <div class="ms-3">
                              <h5>{{ $summary['users'] }}</h5>
                              <small class="mb-0">Users</small>
                           </div>
                        </div>
                     </div>
                     <div class="mb-4">
                        <div class="flex-wrap d-flex justify-content-between">
                           <h2 class="mb-2">${{ number_format($summary['profit'], 2) }}</h2>
                           <div>
                              <span class="badge bg-success rounded-pill">YoY 24%</span>
                           </div>
                        </div>
                        <p class="text-info">Total Profit</p>
                     </div>
                     <div class="grid-cols-2 d-grid gap-card">
                        <button class="p-2 btn btn-primary text-uppercase">SUMMARY</button>
                        <button class="p-2 btn btn-info text-uppercase">ANALYTICS</button>
                     </div>
                  </div>
               </div>
               <div class="card" data-aos="fade-up" data-aos-delay="500">
                  <div class="text-center card-body d-flex justify-content-around">
                     <div>
                        <h2 class="mb-2">{{ $products }}</h2>
                        <p class="mb-0 text-gray">Total Products</p>
                     </div>
                     <hr class="hr-vertial">
                     <div>
                        <h2 class="mb-2">{{ $customers }}</h2>
                        <p class="mb-0 text-gray">Total Customers</p>
                     </div>
                  </div>
               </div> 
            </div>
            <div class="col-md-12 col-lg-12">
               <div class="card" data-aos="fade-up" data-aos-delay="600">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="mb-2 card-title">Recent Activity</h4>
                        <p class="mb-0">
                           <svg class ="me-2 icon-24" width="24" height="24" viewBox="0 0 24 24">
                              <path fill="#17904b" d="M13,20H11V8L5.5,13.5L4.08,12.08L12,4.16L19.92,12.08L18.5,13.5L13,8V20Z" />
                           </svg>
                           System updates
                        </p>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="mb-2  d-flex profile-media align-items-top">
                        <div class="mt-1 profile-dots-pills border-primary"></div>
                        <div class="ms-4">
                           <h6 class="mb-1 ">New user registered</h6>
                           <span class="mb-0">Today {{ now()->format('H:i') }}</span>
                        </div>
                     </div>
                     <div class="mb-2  d-flex profile-media align-items-top">
                        <div class="mt-1 profile-dots-pills border-primary"></div>
                        <div class="ms-4">
                           <h6 class="mb-1 ">New product added</h6>
                           <span class="mb-0">Today {{ now()->subHours(2)->format('H:i') }}</span>
                        </div>
                     </div>
                     <div class="mb-2  d-flex profile-media align-items-top">
                        <div class="mt-1 profile-dots-pills border-primary"></div>
                        <div class="ms-4">
                           <h6 class="mb-1 ">Sales report generated</h6>
                           <span class="mb-0">Today {{ now()->subHours(5)->format('H:i') }}</span>
                        </div>
                     </div>
                     <div class="mb-2  d-flex profile-media align-items-top">
                        <div class="mt-1 profile-dots-pills border-primary"></div>
                        <div class="ms-4">
                           <h6 class="mb-1 ">System backup completed</h6>
                           <span class="mb-0">Yesterday {{ now()->subDay()->format('H:i') }}</span>
                        </div>
                     </div>
                     <div class="mb-1  d-flex profile-media align-items-top">
                        <div class="mt-1 profile-dots-pills border-primary"></div>
                        <div class="ms-4">
                           <h6 class="mb-1 ">New supplier added</h6>
                           <span class="mb-0">Yesterday {{ now()->subDay()->subHours(3)->format('H:i') }}</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div> 
   @elseif($role === 'kasir')
      <!-- Dashboard Kasir -->
      <div class="col-md-12 col-lg-8">
         <div class="row">
            <div class="col-md-12">
               <div class="card" data-aos="fade-up" data-aos-delay="800">
                  <div class="flex-wrap card-header d-flex justify-content-between align-items-center">
                     <div class="header-title">
                        <h4 class="card-title">${{ number_format($summary['todaySales'], 2) }}</h4>
                        <p class="mb-0">Today's Sales</p>          
                     </div>
                     <div class="d-flex align-items-center align-self-center">
                        <div class="d-flex align-items-center text-primary">
                           <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                              <g>
                                 <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                              </g>
                           </svg>
                           <div class="ms-2">
                              <span class="text-gray">Sales</span>
                           </div>
                        </div>
                        <div class="d-flex align-items-center ms-3 text-info">
                           <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                              <g>
                                 <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                              </g>
                           </svg>
                           <div class="ms-2">
                              <span class="text-gray">Returns</span>
                           </div>
                        </div>
                     </div>
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton22" data-bs-toggle="dropdown" aria-expanded="false">
                        Today
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton22">
                           <li><a class="dropdown-item" href="#">Today</a></li>
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div id="d-main" class="d-main"></div>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-xl-6">
               <div class="card" data-aos="fade-up" data-aos-delay="900">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="card-title">Sales by Category</h4>            
                     </div>   
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                           Today
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                           <li><a class="dropdown-item" href="#">Today</a></li>
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="flex-wrap d-flex align-items-center justify-content-between">
                        <div id="myChart" class="col-md-8 col-lg-8 myChart"></div>
                        <div class="d-grid gap col-md-4 col-lg-4">
                           <div class="d-flex align-items-start">
                              <svg class="mt-2 icon-14" xmlns="http://www.w3.org/2000/svg" width="14" viewBox="0 0 24 24" fill="#3a57e8">
                                 <g>
                                    <circle cx="12" cy="12" r="8" fill="#3a57e8"></circle>
                                 </g>
                              </svg>
                              <div class="ms-3">
                                 <span class="text-gray">Fashion</span>
                                 <h6>{{ $summary['fashionSales'] ?? 0 }}</h6>
                              </div>
                           </div>
                           <div class="d-flex align-items-start">
                              <svg class="mt-2 icon-14" xmlns="http://www.w3.org/2000/svg" width="14" viewBox="0 0 24 24" fill="#4bc7d2">
                                 <g>
                                    <circle cx="12" cy="12" r="8" fill="#4bc7d2"></circle>
                                 </g>
                              </svg>
                              <div class="ms-3">
                                 <span class="text-gray">Electronics</span>
                                 <h6>{{ $summary['electronicsSales'] ?? 0 }}</h6>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-xl-6">
               <div class="card" data-aos="fade-up" data-aos-delay="1000">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="card-title">Payment Methods</h4>            
                     </div>
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-expanded="false">
                           Today
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton3">
                           <li><a class="dropdown-item" href="#">Today</a></li>
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div id="d-activity" class="d-activity"></div>
                  </div>
               </div>
            </div>         
            <div class="col-md-12 col-lg-12">
               <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="mb-2 card-title">Recent Transactions</h4>
                        <p class="mb-0">
                           <svg class ="me-2 text-primary icon-24" width="24"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z" />
                           </svg>
                           {{ $summary['todayTransactions'] }} transactions today
                        </p>            
                     </div>
                  </div>
                  <div class="p-0 card-body">
                     <div class="mt-4 table-responsive">
                        <table id="basic-table" class="table mb-0 table-striped" role="grid">
                           <thead>
                              <tr>
                                 <th>INVOICE</th>
                                 <th>CUSTOMER</th>
                                 <th>DATE</th>
                                 <th>AMOUNT</th>
                                 <th>STATUS</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach($summary['recentTransactions'] as $transaction)
                                 <tr>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <div class="rounded bg-soft-primary img-fluid avatar-40 me-3 d-flex align-items-center justify-content-center">
                                             <span class="text-primary fw-bold">#{{ $transaction->id }}</span>
                                          </div>
                                          <h6>INV-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</h6>
                                       </div>
                                    </td>
                                    <td>{{ $transaction->customer?->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</td>

                                    <td>${{ number_format($transaction->total, 2) }}</td>
                                    <td>
                                       <span class="badge bg-success">Completed</span>
                                    </td>
                                 </tr>
                              @endforeach
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="col-md-12 col-lg-4">
         <div class="row">
            <div class="col-md-12 col-lg-12">
               <div class="card credit-card-widget" data-aos="fade-up" data-aos-delay="900">
                  <div class="pb-4 border-0 card-header">
                     <div class="p-4 border border-white rounded primary-gradient-card">
                        <div class="d-flex justify-content-between align-items-center">
                           <div>
                              <h5 class="font-weight-bold">KASIR </h5>
                              <P class="mb-0">CASHIER ACCOUNT</P>  
                           </div>
                           <div class="master-card-content">
                              <svg class="master-card-1 icon-60" width="60"  viewBox="0 0 24 24">
                                 <path fill="#ffffff" d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                              </svg>
                              <svg class="master-card-2 icon-60" width="60"  viewBox="0 0 24 24">
                                 <path fill="#ffffff" d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                              </svg>
                           </div>
                        </div>
                        <div class="my-4">
                           <div class="card-number">
                              <span class="fs-5 me-2">KASIR</span>
                              <span class="fs-5 me-2">****</span>
                              <span class="fs-5 me-2">****</span>
                              <span class="fs-5">{{ $user->id }}</span>
                           </div>
                        </div>
                        <div class="mb-2 d-flex align-items-center justify-content-between">
                           <p class="mb-0">Cashier</p>
                           <p class="mb-0">Since</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                           <h6>{{ $user->name }}</h6>
                           <h6 class="ms-5">{{ $user->created_at->format('m/y') }}</h6>
                        </div>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="flex-wrap mb-4 d-flex align-itmes-center justify-content-between">
                        <div class="d-flex align-itmes-center me-0 me-md-4">
                           <div>
                              <div class="p-3 mb-2 rounded bg-soft-primary">
                                 <svg class="icon-20"  width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M16.9303 7C16.9621 6.92913 16.977 6.85189 16.9739 6.77432H17C16.8882 4.10591 14.6849 2 12.0049 2C9.325 2 7.12172 4.10591 7.00989 6.77432C6.9967 6.84898 6.9967 6.92535 7.00989 7H6.93171C5.65022 7 4.28034 7.84597 3.88264 10.1201L3.1049 16.3147C2.46858 20.8629 4.81062 22 7.86853 22H16.1585C19.2075 22 21.4789 20.3535 20.9133 16.3147L20.1444 10.1201C19.676 7.90964 18.3503 7 17.0865 7H16.9303ZM15.4932 7C15.4654 6.92794 15.4506 6.85153 15.4497 6.77432C15.4497 4.85682 13.8899 3.30238 11.9657 3.30238C10.0416 3.30238 8.48184 4.85682 8.48184 6.77432C8.49502 6.84898 8.49502 6.92535 8.48184 7H15.4932ZM9.097 12.1486C8.60889 12.1486 8.21321 11.7413 8.21321 11.2389C8.21321 10.7366 8.60889 10.3293 9.097 10.3293C9.5851 10.3293 9.98079 10.7366 9.98079 11.2389C9.98079 11.7413 9.5851 12.1486 9.097 12.1486ZM14.002 11.2389C14.002 11.7413 14.3977 12.1486 14.8858 12.1486C15.3739 12.1486 15.7696 11.7413 15.7696 11.2389C15.7696 10.7366 15.3739 10.3293 14.8858 10.3293C14.3977 10.3293 14.002 10.7366 14.002 11.2389Z" fill="currentColor"></path>                                            
                                 </svg>
                              </div>
                           </div>
                           <div class="ms-3">
                              <h5>{{ $summary['todayTransactions'] }}</h5>
                              <small class="mb-0">Transactions</small>
                           </div>
                        </div>
                        <div class="d-flex align-itmes-center">
                           <div>
                              <div class="p-3 mb-2 rounded bg-soft-info">
                                 <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.1213 11.2331H16.8891C17.3088 11.2331 17.6386 10.8861 17.6386 10.4677C17.6386 10.0391 17.3088 9.70236 16.8891 9.70236H14.1213C13.7016 9.70236 13.3719 10.0391 13.3719 10.4677C13.3719 10.8861 13.7016 11.2331 14.1213 11.2331ZM20.1766 5.92749C20.7861 5.92749 21.1858 6.1418 21.5855 6.61123C21.9852 7.08067 22.0551 7.7542 21.9652 8.36549L21.0159 15.06C20.8361 16.3469 19.7569 17.2949 18.4879 17.2949H7.58639C6.25742 17.2949 5.15828 16.255 5.04837 14.908L4.12908 3.7834L2.62026 3.51807C2.22057 3.44664 1.94079 3.04864 2.01073 2.64043C2.08068 2.22305 2.47038 1.94649 2.88006 2.00874L5.2632 2.3751C5.60293 2.43735 5.85274 2.72207 5.88272 3.06905L6.07257 5.35499C6.10254 5.68257 6.36234 5.92749 6.68209 5.92749H20.1766ZM7.42631 18.9079C6.58697 18.9079 5.9075 19.6018 5.9075 20.459C5.9075 21.3061 6.58697 22 7.42631 22C8.25567 22 8.93514 21.3061 8.93514 20.459C8.93514 19.6018 8.25567 18.9079 7.42631 18.9079ZM18.6676 18.9079C17.8282 18.9079 17.1487 19.6018 17.1487 20.459C17.1487 21.3061 17.8282 22 18.6676 22C19.4969 22 20.1764 21.3061 20.1764 20.459C20.1764 19.6018 19.4969 18.9079 18.6676 18.9079Z" fill="currentColor"></path>                                            
                                 </svg>                                        
                              </div>
                           </div>
                           <div class="ms-3">
                              <h5>{{ $customers }}</h5>
                              <small class="mb-0">Customers</small>
                           </div>
                        </div>
                     </div>
                     <div class="mb-4">
                        <div class="flex-wrap d-flex justify-content-between">
                           <h2 class="mb-2">${{ number_format($summary['todaySales'], 2) }}</h2>
                           <div>
                              <span class="badge bg-success rounded-pill">Today</span>
                           </div>
                        </div>
                        <p class="text-info">Today's Sales</p>
                     </div>
                     <div class="grid-cols-2 d-grid gap-card">
                        <a href="{{ route('transactions.store') }}" class="p-2 btn btn-primary text-uppercase">NEW SALE</a>
                        <a href="{{ route('transactions.index') }}" class="p-2 btn btn-info text-uppercase">HISTORY</a>
                     </div>
                  </div>
               </div>
               <div class="card" data-aos="fade-up" data-aos-delay="500">
                  <div class="text-center card-body d-flex justify-content-around">
                     <div>
                        <h2 class="mb-2">{{ $summary['todayTransactions'] }}</h2>
                        <p class="mb-0 text-gray">Today's Transactions</p>
                     </div>
                     <hr class="hr-vertial">
                     <div>
                        <h2 class="mb-2">{{ $products }}</h2>
                        <p class="mb-0 text-gray">Available Products</p>
                     </div>
                  </div>
               </div> 
            </div>
            <div class="col-md-12 col-lg-12">
               <div class="card" data-aos="fade-up" data-aos-delay="600">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="mb-2 card-title">Recent Activity</h4>
                        <p class="mb-0">
                           <svg class ="me-2 icon-24" width="24" height="24" viewBox="0 0 24 24">
                              <path fill="#17904b" d="M13,20H11V8L5.5,13.5L4.08,12.08L12,4.16L19.92,12.08L18.5,13.5L13,8V20Z" />
                           </svg>
                           Sales activity
                        </p>
                     </div>
                  </div>
                  <div class="card-body">
                     @foreach($summary['recentTransactions'] as $transaction)
                        <div class="mb-2  d-flex profile-media align-items-top">
                           <div class="mt-1 profile-dots-pills border-primary"></div>
                           <div class="ms-4">
                              <h6 class="mb-1 ">Sale #{{ $transaction->id }}</h6>
                              <span class="mb-0">
                                 {{ $transaction->customer?->name ?? 'Guest' }} - ${{ number_format($transaction->total, 2) }}
                              </span>
                           </div>
                        </div>
                     @endforeach
                  </div>
               </div>
            </div>
         </div>
      </div> 
   @elseif($role === 'gudang')
      <!-- Dashboard Gudang -->
      <div class="col-md-12 col-lg-8">
         <div class="row">
            <div class="col-md-12">
               <div class="card" data-aos="fade-up" data-aos-delay="800">
                  <div class="flex-wrap card-header d-flex justify-content-between align-items-center">
                     <div class="header-title">
                        <h4 class="card-title">{{ $summary['lowStock'] }}</h4>
                        <p class="mb-0">Low Stock Products</p>          
                     </div>
                     <div class="d-flex align-items-center align-self-center">
                        <div class="d-flex align-items-center text-primary">
                           <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                              <g>
                                 <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                              </g>
                           </svg>
                           <div class="ms-2">
                              <span class="text-gray">In Stock</span>
                           </div>
                        </div>
                        <div class="d-flex align-items-center ms-3 text-info">
                           <svg class="icon-12" xmlns="http://www.w3.org/2000/svg" width="12" viewBox="0 0 24 24" fill="currentColor">
                              <g>
                                 <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                              </g>
                           </svg>
                           <div class="ms-2">
                              <span class="text-gray">Out of Stock</span>
                           </div>
                        </div>
                     </div>
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton22" data-bs-toggle="dropdown" aria-expanded="false">
                        Today
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton22">
                           <li><a class="dropdown-item" href="#">Today</a></li>
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div id="d-main" class="d-main"></div>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-xl-6">
               <div class="card" data-aos="fade-up" data-aos-delay="900">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="card-title">Stock by Category</h4>            
                     </div>   
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                           Today
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                           <li><a class="dropdown-item" href="#">Today</a></li>
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="flex-wrap d-flex align-items-center justify-content-between">
                        <div id="myChart" class="col-md-8 col-lg-8 myChart"></div>
                        <div class="d-grid gap col-md-4 col-lg-4">
                           <div class="d-flex align-items-start">
                              <svg class="mt-2 icon-14" xmlns="http://www.w3.org/2000/svg" width="14" viewBox="0 0 24 24" fill="#3a57e8">
                                 <g>
                                    <circle cx="12" cy="12" r="8" fill="#3a57e8"></circle>
                                 </g>
                              </svg>
                              <div class="ms-3">
                                 <span class="text-gray">Fashion</span>
                                 <h6>{{ $summary['fashionStock'] ?? 0 }}</h6>
                              </div>
                           </div>
                           <div class="d-flex align-items-start">
                              <svg class="mt-2 icon-14" xmlns="http://www.w3.org/2000/svg" width="14" viewBox="0 0 24 24" fill="#4bc7d2">
                                 <g>
                                    <circle cx="12" cy="12" r="8" fill="#4bc7d2"></circle>
                                 </g>
                              </svg>
                              <div class="ms-3">
                                 <span class="text-gray">Electronics</span>
                                 <h6>{{ $summary['electronicsStock'] ?? 0 }}</h6>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-xl-6">
               <div class="card" data-aos="fade-up" data-aos-delay="1000">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="card-title">Stock Movements</h4>            
                     </div>
                     <div class="dropdown">
                        <a href="#" class="text-gray dropdown-toggle" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-expanded="false">
                           Today
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton3">
                           <li><a class="dropdown-item" href="#">Today</a></li>
                           <li><a class="dropdown-item" href="#">This Week</a></li>
                           <li><a class="dropdown-item" href="#">This Month</a></li>
                        </ul>
                     </div>
                  </div>
                  <div class="card-body">
                     <div id="d-activity" class="d-activity"></div>
                  </div>
               </div>
            </div>         
            <div class="col-md-12 col-lg-12">
               <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="mb-2 card-title">Low Stock Products</h4>
                        <p class="mb-0">
                           <svg class ="me-2 text-primary icon-24" width="24"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z" />
                           </svg>
                           {{ $summary['lowStock'] }} products need restock
                        </p>            
                     </div>
                  </div>
                  <div class="p-0 card-body">
                     <div class="mt-4 table-responsive">
                        <table id="basic-table" class="table mb-0 table-striped" role="grid">
                           <thead>
                              <tr>
                                 <th>PRODUCT</th>
                                 <th>CATEGORY</th>
                                 <th>CURRENT STOCK</th>
                                 <th>MIN STOCK</th>
                                 <th>STATUS</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach($summary['lowStockProducts'] as $product)
                                 <tr>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img class="rounded bg-soft-primary img-fluid avatar-40 me-3" src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}">
                                          <h6>{{ $product->name }}</h6>
                                       </div>
                                    </td>
                                    <td>{{ $product->category->name }}</td>
                                    <td>{{ $product->base_stock }}</td>
                                    <td>{{ $product->min_stock }}</td>
                                    <td>
                                       <span class="badge bg-danger">Low Stock</span>
                                    </td>
                                 </tr>
                              @endforeach
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-lg-12">
               <div class="overflow-hidden card" data-aos="fade-up" data-aos-delay="600">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="mb-2 card-title">Recent Purchases</h4>
                        <p class="mb-0">
                           <svg class ="me-2 text-primary icon-24" width="24"  viewBox="0 0 24 24">
                              <path fill="currentColor" d="M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z" />
                           </svg>
                           Latest purchase orders
                        </p>            
                     </div>
                  </div>
                  <div class="p-0 card-body">
                     <div class="mt-4 table-responsive">
                        <table id="basic-table" class="table mb-0 table-striped" role="grid">
                           <thead>
                              <tr>
                                 <th>PO NUMBER</th>
                                 <th>SUPPLIER</th>
                                 <th>DATE</th>
                                 <th>AMOUNT</th>
                                 <th>STATUS</th>
                              </tr>
                           </thead>
                           <tbody>
                              @foreach($summary['recentPurchases'] as $purchase)
                                 <tr>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <div class="rounded bg-soft-primary img-fluid avatar-40 me-3 d-flex align-items-center justify-content-center">
                                             <span class="text-primary fw-bold">#{{ $purchase->id }}</span>
                                          </div>
                                          <h6>PO-{{ str_pad($purchase->id, 5, '0', STR_PAD_LEFT) }}</h6>
                                       </div>
                                    </td>
                                    <td>{{ $purchase->supplier->name }}</td>
                                    <td>{{ $purchase->purchase_date?->format('d M Y') ?? '-' }}</td>
                                    <td>${{ number_format($purchase->total, 2) }}</td>
                                    <td>
                                       <span class="badge bg-warning">Pending</span>
                                    </td>
                                 </tr>
                              @endforeach
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="col-md-12 col-lg-4">
         <div class="row">
            <div class="col-md-12 col-lg-12">
               <div class="card credit-card-widget" data-aos="fade-up" data-aos-delay="900">
                  <div class="pb-4 border-0 card-header">
                     <div class="p-4 border border-white rounded primary-gradient-card">
                        <div class="d-flex justify-content-between align-items-center">
                           <div>
                              <h5 class="font-weight-bold">GUDANG </h5>
                              <P class="mb-0">WAREHOUSE ACCOUNT</P>  
                           </div>
                           <div class="master-card-content">
                              <svg class="master-card-1 icon-60" width="60"  viewBox="0 0 24 24">
                                 <path fill="#ffffff" d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                              </svg>
                              <svg class="master-card-2 icon-60" width="60"  viewBox="0 0 24 24">
                                 <path fill="#ffffff" d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                              </svg>
                           </div>
                        </div>
                        <div class="my-4">
                           <div class="card-number">
                              <span class="fs-5 me-2">GUDANG</span>
                              <span class="fs-5 me-2">****</span>
                              <span class="fs-5 me-2">****</span>
                              <span class="fs-5">{{ $user->id }}</span>
                           </div>
                        </div>
                        <div class="mb-2 d-flex align-items-center justify-content-between">
                           <p class="mb-0">Warehouse</p>
                           <p class="mb-0">Since</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                           <h6>{{ $user->name }}</h6>
                           <h6 class="ms-5">{{ $user->created_at->format('m/y') }}</h6>
                        </div>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="flex-wrap mb-4 d-flex align-itmes-center justify-content-between">
                        <div class="d-flex align-itmes-center me-0 me-md-4">
                           <div>
                              <div class="p-3 mb-2 rounded bg-soft-primary">
                                 <svg class="icon-20"  width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M16.9303 7C16.9621 6.92913 16.977 6.85189 16.9739 6.77432H17C16.8882 4.10591 14.6849 2 12.0049 2C9.325 2 7.12172 4.10591 7.00989 6.77432C6.9967 6.84898 6.9967 6.92535 7.00989 7H6.93171C5.65022 7 4.28034 7.84597 3.88264 10.1201L3.1049 16.3147C2.46858 20.8629 4.81062 22 7.86853 22H16.1585C19.2075 22 21.4789 20.3535 20.9133 16.3147L20.1444 10.1201C19.676 7.90964 18.3503 7 17.0865 7H16.9303ZM15.4932 7C15.4654 6.92794 15.4506 6.85153 15.4497 6.77432C15.4497 4.85682 13.8899 3.30238 11.9657 3.30238C10.0416 3.30238 8.48184 4.85682 8.48184 6.77432C8.49502 6.84898 8.49502 6.92535 8.48184 7H15.4932ZM9.097 12.1486C8.60889 12.1486 8.21321 11.7413 8.21321 11.2389C8.21321 10.7366 8.60889 10.3293 9.097 10.3293C9.5851 10.3293 9.98079 10.7366 9.98079 11.2389C9.98079 11.7413 9.5851 12.1486 9.097 12.1486ZM14.002 11.2389C14.002 11.7413 14.3977 12.1486 14.8858 12.1486C15.3739 12.1486 15.7696 11.7413 15.7696 11.2389C15.7696 10.7366 15.3739 10.3293 14.8858 10.3293C14.3977 10.3293 14.002 10.7366 14.002 11.2389Z" fill="currentColor"></path>                                            
                                 </svg>
                              </div>
                           </div>
                           <div class="ms-3">
                              <h5>{{ $products }}</h5>
                              <small class="mb-0">Products</small>
                           </div>
                        </div>
                        <div class="d-flex align-itmes-center">
                           <div>
                              <div class="p-3 mb-2 rounded bg-soft-info">
                                 <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.1213 11.2331H16.8891C17.3088 11.2331 17.6386 10.8861 17.6386 10.4677C17.6386 10.0391 17.3088 9.70236 16.8891 9.70236H14.1213C13.7016 9.70236 13.3719 10.0391 13.3719 10.4677C13.3719 10.8861 13.7016 11.2331 14.1213 11.2331ZM20.1766 5.92749C20.7861 5.92749 21.1858 6.1418 21.5855 6.61123C21.9852 7.08067 22.0551 7.7542 21.9652 8.36549L21.0159 15.06C20.8361 16.3469 19.7569 17.2949 18.4879 17.2949H7.58639C6.25742 17.2949 5.15828 16.255 5.04837 14.908L4.12908 3.7834L2.62026 3.51807C2.22057 3.44664 1.94079 3.04864 2.01073 2.64043C2.08068 2.22305 2.47038 1.94649 2.88006 2.00874L5.2632 2.3751C5.60293 2.43735 5.85274 2.72207 5.88272 3.06905L6.07257 5.35499C6.10254 5.68257 6.36234 5.92749 6.68209 5.92749H20.1766ZM7.42631 18.9079C6.58697 18.9079 5.9075 19.6018 5.9075 20.459C5.9075 21.3061 6.58697 22 7.42631 22C8.25567 22 8.93514 21.3061 8.93514 20.459C8.93514 19.6018 8.25567 18.9079 7.42631 18.9079ZM18.6676 18.9079C17.8282 18.9079 17.1487 19.6018 17.1487 20.459C17.1487 21.3061 17.8282 22 18.6676 22C19.4969 22 20.1764 21.3061 20.1764 20.459C20.1764 19.6018 19.4969 18.9079 18.6676 18.9079Z" fill="currentColor"></path>                                            
                                 </svg>                                        
                              </div>
                           </div>
                           <div class="ms-3">
                              <h5>{{ $summary['stockOpname'] }}</h5>
                              <small class="mb-0">Stock Opname</small>
                           </div>
                        </div>
                     </div>
                     <div class="mb-4">
                        <div class="flex-wrap d-flex justify-content-between">
                           <h2 class="mb-2">{{ $summary['lowStock'] }}</h2>
                           <div>
                              <span class="badge bg-danger rounded-pill">Need Restock</span>
                           </div>
                        </div>
                        <p class="text-info">Low Stock Products</p>
                     </div>
                     <div class="grid-cols-2 d-grid gap-card">
                        <a href="{{ route('purchases.store') }}" class="p-2 btn btn-primary text-uppercase">NEW PO</a>
                        <a href="{{ route('opname.store') }}" class="p-2 btn btn-info text-uppercase">STOCK OPNAME</a>
                     </div>
                  </div>
               </div>
               <div class="card" data-aos="fade-up" data-aos-delay="500">
                  <div class="text-center card-body d-flex justify-content-around">
                     <div>
                        <h2 class="mb-2">{{ $summary['adjustments'] }}</h2>
                        <p class="mb-0 text-gray">Stock Adjustments</p>
                     </div>
                     <hr class="hr-vertial">
                     <div>
                        <h2 class="mb-2">{{ $suppliers }}</h2>
                        <p class="mb-0 text-gray">Suppliers</p>
                     </div>
                  </div>
               </div> 
            </div>
            <div class="col-md-12 col-lg-12">
               <div class="card" data-aos="fade-up" data-aos-delay="600">
                  <div class="flex-wrap card-header d-flex justify-content-between">
                     <div class="header-title">
                        <h4 class="mb-2 card-title">Recent Activity</h4>
                        <p class="mb-0">
                           <svg class ="me-2 icon-24" width="24" height="24" viewBox="0 0 24 24">
                              <path fill="#17904b" d="M13,20H11V8L5.5,13.5L4.08,12.08L12,4.16L19.92,12.08L18.5,13.5L13,8V20Z" />
                           </svg>
                           Warehouse activity
                        </p>
                     </div>
                  </div>
                  <div class="card-body">
                     @foreach($summary['recentPurchases'] as $purchase)
                        <div class="mb-2  d-flex profile-media align-items-top">
                           <div class="mt-1 profile-dots-pills border-primary"></div>
                           <div class="ms-4">
                              <h6 class="mb-1 ">Purchase #{{ $purchase->id }}</h6>
                              <span class="mb-0">{{ $purchase->supplier->name }} - ${{ number_format($purchase->total, 2) }}</span>
                           </div>
                        </div>
                     @endforeach
                  </div>
               </div>
            </div>
         </div>
      </div> 
   @endif
</div>
</div>
@endsection