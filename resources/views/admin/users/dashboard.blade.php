@extends('admin.layouts.master')
@section('content')
<div class="container-fluid middle-content dashboard-content">
    <div class="page-title">
       <h2 class="mobile-hide"><i class="home-black"></i>Dashboard</h2>
       <div class="right-title">
          <button class="primary-btn blue-button"><i class="icon-plus"></i>New Subscription Plan</button>
          <a href ="{{ route('skill-categories.index') }}" class="primary-btn black-button"><i class="icon-eye"></i>Skill Categories</a>
       </div>
    </div>
    <!-- First Row -->
    <div class="row equal-height-row">
       <div class="col-lg-7 col-sm-12">
          <div class="row">
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card blue-card">
                   <i class="trades-tile"></i>
                   <div class="stat-card-text">Registered Tradesmen</div>
                   <div class="stat-card-number">1305</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card orange-card">
                   <i class="agencies-tile"></i>
                   <div class="stat-card-text">Registered Agencies</div>
                   <div class="stat-card-number">50</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card green-card">
                   <i class="jobs-tile"></i>
                   <div class="stat-card-text">Jobs Posted</div>
                   <div class="stat-card-number">43</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card black-card">
                   <i class="skill-tile"></i>
                   <div class="stat-card-text">Skill Categories</div>
                   <div class="stat-card-number">15</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card grey-card">
                   <i class="badge-tile"></i>
                   <div class="stat-card-text">Badges</div>
                   <div class="stat-card-number">03</div>
                </div>
             </div>
             <div class="col-lg-4 col-sm-12">
                <div class="stat-card rust-card">
                   <i class="subscription-tile"></i>
                   <div class="stat-card-text">Subscription</div>
                   <div class="stat-card-number">15</div>
                </div>
             </div>
          </div>
       </div>
       <div class="col-lg-5  col-sm-12 white-backgound">
          <div class="table-responsive dashboard-table fix-height-table">
             <div class="table-title">
                <b> Registered Agencies</b>
                <a class="ms-auto" href="{{ route('agency.index') }}"><button class="transparent-button">View All</button></a>
             </div>
             <table class="table ">
                <thead>
                   <tr>
                      <th scope="col"></th>
                      <th scope="col">Name</th>
                      <th scope="col">Location</th>
                      <th scope="col">Jobs</th>
                      <th scope="col" class="text-center">Rating</th>
                      <th scope="col">Actions</th>
                   </tr>
                </thead>
                <tbody>
                   <tr>
                      <th scope="row"><img src="../../images/icons/brand-logo1.png" /></th>
                      <td>Steelbird</td>
                      <td>800 Howard Ave, New Haven,..</td>
                      <td class="text-center">101</td>
                      <td>
                         <div id="full-stars-example">
                            <div class="rating-group">
                               <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-1" value="1"
                                  type="radio">
                               <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-2" value="2"
                                  type="radio">
                               <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-3" value="3"
                                  type="radio" checked>
                               <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-4" value="4"
                                  type="radio">
                               <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-5" value="5"
                                  type="radio">
                            </div>
                         </div>
                      </td>
                      <td><i class="fa fa-eye view-entry active"></i></td>
                   </tr>
                   <tr>
                      <th scope="row"><img src="../../images/icons/brand-logo2.png" /></th>
                      <td>Brick & Mortar</td>
                      <td>c1/210 Willoughby Rd, St Leonards...</td>
                      <td class="text-center">20</td>
                      <td>
                         <div id="full-stars-example">
                            <div class="rating-group">
                               <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-1" value="1"
                                  type="radio">
                               <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-2" value="2"
                                  type="radio">
                               <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-3" value="3"
                                  type="radio" checked>
                               <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-4" value="4"
                                  type="radio">
                               <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-5" value="5"
                                  type="radio">
                            </div>
                         </div>
                      </td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                   <tr>
                      <th scope="row"><img src="../../images/icons/brand-logo1.png" /></th>
                      <td>Solid Solutions</td>
                      <td>Grand Commercial Tower, ...</td>
                      <td class="text-center">50</td>
                      <td>
                         <div id="full-stars-example">
                            <div class="rating-group">
                               <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-1" value="1"
                                  type="radio">
                               <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-2" value="2"
                                  type="radio">
                               <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-3" value="3"
                                  type="radio" checked>
                               <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-4" value="4"
                                  type="radio">
                               <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-5" value="5"
                                  type="radio">
                            </div>
                         </div>
                      </td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                   <tr>
                      <th scope="row"><img src="../../images/icons/brand-logo1.png" /></th>
                      <td>Ironworks</td>
                      <td>4650 Harrison Blvd, Ogden, UT...</td>
                      <td class="text-center">10</td>
                      <td>
                         <div id="full-stars-example">
                            <div class="rating-group">
                               <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-1" value="1"
                                  type="radio">
                               <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-2" value="2"
                                  type="radio">
                               <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-3" value="3"
                                  type="radio" checked>
                               <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-4" value="4"
                                  type="radio">
                               <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-5" value="5"
                                  type="radio">
                            </div>
                         </div>
                      </td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                   <tr>
                      <th scope="row"><img src="../../images/icons/brand-logo4.png" /></th>
                      <td>Rock Solid Builders</td>
                      <td>03/251 Oxford St, Bondi Junction..</td>
                      <td class="text-center">5</td>
                      <td>
                         <div id="full-stars-example">
                            <div class="rating-group">
                               <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-1" value="1"
                                  type="radio">
                               <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-2" value="2"
                                  type="radio">
                               <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-3" value="3"
                                  type="radio" checked>
                               <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-4" value="4"
                                  type="radio">
                               <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-5" value="5"
                                  type="radio">
                            </div>
                         </div>
                      </td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                   <tr>
                      <th scope="row"><img src="../../images/icons/brand-logo3.png" /></th>
                      <td>Larry the Bird</td>
                      <td>4650 Harrison Blvd, Ogden, UT...</td>
                      <td class="text-center">80</td>
                      <td>
                         <div id="full-stars-example">
                            <div class="rating-group">
                               <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-1" value="1"
                                  type="radio">
                               <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-2" value="2"
                                  type="radio">
                               <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-3" value="3"
                                  type="radio" checked>
                               <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-4" value="4"
                                  type="radio">
                               <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                  class="rating__icon rating__icon--star fa fa-star"></i></label>
                               <input class="rating__input" name="rating" id="rating-5" value="5"
                                  type="radio">
                            </div>
                         </div>
                      </td>
                      <td><i class="fa fa-eye view-entry"></i></td>
                   </tr>
                </tbody>
             </table>
          </div>
       </div>
    </div>
    <!-- Second Row -->
    <div class="row">
               <!--interactive-table-->
               <div class="col-lg-4 col-sm-12">
                  <div class="bar-chart">
                     <div class="table-title">
                        <b> Total Earnings</b>
                        <span class="chart-total">$25,000</span>
                     </div>
                     <div id="myChart" width="900" height="600"></div> 
                  </div>
               </div>
               <div class="col-lg-4 col-sm-12">
                  <div class="table-responsive dashboard-table">
                     <div class="table-title">
                        <b> Registered Tradesmen</b>
                        <a class="ms-auto" href="{{ route('trader.index') }}"><button class="transparent-button">View All</button></a>
                     </div>
                     <table class="table">
                        <thead>
                           <tr>
                              <th scope="col"></th>
                              <th scope="col">Name</th>
                              <th scope="col">Skill</th>
                              <th scope="col" class="text-center">Rating</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <th scope="row"><img src="../../images/icons/brand-logo1.png" /></th>
                              <td>Steelbird</td>
                              <td>Auto Mechanic</td>
                              <td>
                                 <div id="full-stars-example">
                                    <div class="rating-group">
                                       <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-1" value="1"
                                          type="radio">
                                       <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-2" value="2"
                                          type="radio">
                                       <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-3" value="3"
                                          type="radio" checked>
                                       <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-4" value="4"
                                          type="radio">
                                       <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-5" value="5"
                                          type="radio">
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           
                           <tr>
                              <th scope="row"><img src="../../images/icons/brand-logo2.png" /></th>
                              <td>Brick & Mortar</td>
                              <td>Auto Mechanic</td>
                              <td>
                                 <div id="full-stars-example">
                                    <div class="rating-group">
                                       <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-1" value="1"
                                          type="radio">
                                       <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-2" value="2"
                                          type="radio">
                                       <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-3" value="3"
                                          type="radio" checked>
                                       <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-4" value="4"
                                          type="radio">
                                       <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-5" value="5"
                                          type="radio">
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <th scope="row"><img src="../../images/icons/brand-logo1.png" /></th>
                              <td>Solid Solutions</td>
                              <td>Plumber</td>
                              <td>
                                 <div id="full-stars-example">
                                    <div class="rating-group">
                                       <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-1" value="1"
                                          type="radio">
                                       <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-2" value="2"
                                          type="radio">
                                       <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-3" value="3"
                                          type="radio" checked>
                                       <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-4" value="4"
                                          type="radio">
                                       <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-5" value="5"
                                          type="radio">
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <th scope="row"><img src="../../images/icons/brand-logo1.png" /></th>
                              <td>Ironworks</td>
                              <td>Solar Technician</td>
                              <td>
                                 <div id="full-stars-example">
                                    <div class="rating-group">
                                       <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-1" value="1"
                                          type="radio">
                                       <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-2" value="2"
                                          type="radio">
                                       <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-3" value="3"
                                          type="radio" checked>
                                       <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-4" value="4"
                                          type="radio">
                                       <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-5" value="5"
                                          type="radio">
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <th scope="row"><img src="../../images/icons/brand-logo4.png" /></th>
                              <td>Sanitation Worker</td>
                              <td>Electrition</td>
                              <td>
                                 <div id="full-stars-example">
                                    <div class="rating-group">
                                       <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-1" value="1"
                                          type="radio">
                                       <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-2" value="2"
                                          type="radio">
                                       <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-3" value="3"
                                          type="radio" checked>
                                       <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-4" value="4"
                                          type="radio">
                                       <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-5" value="5"
                                          type="radio">
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <th scope="row"><img src="../../images/icons/brand-logo3.png" /></th>
                              <td>Larry the Bird</td>
                              <td>Sanitation Worker</td>
                              <td>
                                 <div id="full-stars-example">
                                    <div class="rating-group">
                                       <label aria-label="1 star" class="rating__label" for="rating-1"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-1" value="1"
                                          type="radio">
                                       <label aria-label="2 stars" class="rating__label" for="rating-2"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-2" value="2"
                                          type="radio">
                                       <label aria-label="3 stars" class="rating__label" for="rating-3"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-3" value="3"
                                          type="radio" checked>
                                       <label aria-label="4 stars" class="rating__label" for="rating-4"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-4" value="4"
                                          type="radio">
                                       <label aria-label="5 stars" class="rating__label" for="rating-5"><i
                                          class="rating__icon rating__icon--star fa fa-star"></i></label>
                                       <input class="rating__input" name="rating" id="rating-5" value="5"
                                          type="radio">
                                    </div>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <div class="col-lg-4 col-sm-12">
                  <div class="dashboard-listing">
                     <div class="listing-title">
                        <b> Subscription Expired This Month</b>
                        <a class="ms-auto"><button class="transparent-button">View All</button></a>
                     </div>
                     <div class="listing-item clearfix">
                        <img src="../../images/icons/brand-logo3.png" alt="">
                        <div style="width:80%">
                           <h4><a href="#">Ironworks Subscription Nearing Expiry</a></h4>
                           <p>40 E 7th St, New York, NY 10003, USA.</p>
                        </div>
                        <small>23 may</small>
                     </div>
                     <div class="listing-item clearfix">
                        <img src="../../images/icons/brand-logo3.png" alt="">
                        <div style="width:80%">
                           <h4><a href="#">Blueprint Subscription Nearing Expiry</a></h4>
                           <p>40 E 7th St, New York, NY 10003, USA.</p>
                        </div>
                        <small>13 may</small>
                     </div>
                     
                     <div class="listing-item clearfix">
                        <img src="../../images/icons/brand-logo3.png" alt="">
                        <div style="width:80%">
                           <h4><a href="#">Homesmiths Subscription Nearing Expiry</a></h4>
                           <p>40 E 7th St, New York, NY 10003, USA.</p>
                        </div>
                        <small>8 may</small>
                     </div>
                     <div class="listing-item clearfix">
                        <img src="../../images/icons/brand-logo4.png" alt="">
                        <div style="width:80%">
                           <h4><a href="#">Homesmiths Subscription Nearing Expiry</a></h4>
                           <p>40 E 7th St, New York, NY 10003, USA.</p>
                        </div>
                        <small>8 may</small>
                     </div>
                  </div>
               </div>
            </div>
</div>
@endsection
@section('script')
<script src="{{ asset('js/apexcharts.min.js') }}"></script>  
<script>
var options = {
          series: [{
          name: 'Month',
          data: [44, 55, 41, 67, 22, 43, 21, 49, 22, 43, 21, 49]
        }, {
          name: 'Earnings',
          data: [100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100]
        }],
          chart: {
          type: 'bar',
          height: 350,
          stacked: true,
          stackType: '100%'
        },
        plotOptions: {
          bar: {
            columnWidth: '30%',
          }
        },
        stroke: {
    show: true,
    curve: 'straight',
    lineCap: 'butt',
    colors: '#000' ,
    width: 1,
    dashArray: 0, 
},
        responsive: [{
          breakpoint: 480,
          options: {
            legend: {
              position: 'bottom',
              offsetX: -10,
              offsetY: 0
            }
          }
        }],
        xaxis: {
          categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov','Dec'
          ],
        },
        fill: {
          opacity: 1
        },
        dataLabels: {
          enabled: false
        },
        colors: ['#004aad','#e2e5ec'],
        legend: {
          position: 'bottom',
          offsetX: -10,
          offsetY: 0
        },
        };

        var chart = new ApexCharts(document.querySelector("#myChart"), options);
        chart.render();
      
      

  
 
</script>
@endsection