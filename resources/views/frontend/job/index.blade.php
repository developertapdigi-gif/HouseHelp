@extends('frontend.layouts.master')
@section('title','Jobs')
@section('content')

    <div id="content" class="">

        <div class="container-fluid middle-content dashboard-content">
            <div class="page-title mobile-page-title">
                <h2 class="desktop-content"><i class="jobs-black"></i>Jobs</h2>
                <div class="middle-title job-middle-title">
                    <button class="primary-btn blue-button">Ongoing</button>
                    <button class="primary-btn white-button">Upcoming</button>
                    <button class="primary-btn white-button">New</button>
                    <button class="primary-btn white-button">Completed</button>
                </div>
                <h2 class="mobile-content"><i class="jobs-black"></i>Jobs</h2>
                <div class="right-filter job-right-filter">
        <a data-bs-toggle="collapse" href="#collapseExample" class="filter-text" aria-expanded="false" aria-controls="collapseExample"><i class="bi bi-sliders"></i>
<b>Filter</b></a> | &nbsp;
                    Showing 246 Results

                    <ul id="collapseExample" class="collapse dropdown-menu dropdown-menu-end  dropdown-menu-left-arrow notifications">
                        <li class="dropdown-header">
                            <div class="form-check filter-block">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">
                                  List View
                                </label>
                            </div>
                            <div class="form-check filter-block">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">
                                  Grid View
                                </label>
                            </div>

                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li class="notification-item">
                            <div>
                                <b>Skill Category</b>
                                <select class="form-select mt-1">
                                    <option>Painter</option>
                                  </select>

                            </div>
                        </li>
                    </ul>

                </div>
            </div>
            <div class="skill-table-heading">Ongoing Jobs</div>
            <div class="table-responsive-lg">
            <table class="table skill-table-list">
                <thead>
                  <tr>
                    <th>Job Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Loaction</th>
                    <th>No of Employees</th>
                    <th>Payment Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Wall Painting</td>
                    <td>2 May 2024</td>
                    <td>28 May 2024</td>
                    <td>675 Street ABC</td>
                    <td>1500</td>
                    <td>
                        <i class="skill-table-action bi bi-geo-alt-fill"></i>
                        <i class="skill-table-action bi bi-eye-fill"></i>

                    </td>
                  </tr>

                </tbody>

              </table>
            </div>



@endsection
@section('script')
<script type="text/javascript">
var ajax_table;
$(document).ready(function() {
    ajax_table = $('#ajax_table').DataTable({
          processing: true,
          serverSide: true,
          order: [[0, 'desc']],
          ajax: {
            url:"{{route('fetch.jobs')}}",
          },
          columns: [
            { data: 'id' },
            { data: 'start_date' },
            { data: 'end_date' },
            { data: 'location' },
            { data: 'number_of_employees' },
            { data: 'buttons' }
        ]
    });
   // ajax_table.column( 0 ).visible( false );
});
