@extends('layouts.user_api.business_app')
@section('content')
    <!--CONTENT CONTAINER-->
    <!--===================================================-->
    <div id="content-container">
      <div class="pageheader">
					<h3><i class="fa fa-th-large"></i> Product Brand </h3>
					<div class="breadcrumb-wrapper">
            <span class="label">You are here:</span>
            <ol class="breadcrumb">
              <li> <a href="{{ route('AllS') }}"> Product</a> </li>
              <li class="active">Product Brand </li>
            </ol>
          </div>
				</div>
        <div id="page-content">
          <div class="row">
            <div class="col-md-8">
              <div class="panel">
                  <div class="panel-heading">
                      <h4 class="panel-title">Brand List</h4>
                  </div>

                  <div class="panel-body">
                    <div class="table-responsive">
                        <table id="demo-dt-basic" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>SL.No</th>
                                    <th>Brand Name</th>
                                    <th>Description</th>
                                    <th>Created Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($Total_Brand as $item)
                                @if(Session::get('business_id') == $item->business)
                                    <tr id="charactersList">
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $item->brand_name }}</td>
                                        <td>{{ $item->brand_description }}</td>
                                        <td><span class="text-muted"><i class="fa fa-clock-o"></i>
                                                {{ Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</span></td>
                                        <td style="align-items: center">
                                            <a href="{{ url('edit/brand') }}/{{ $item->id }}"><i
                                                    class="fa fa-edit text-primary" style="margin-right: 15px"> Edit
                                                </i></a>
                                            {{-- @if (Auth::guard('admin')->user()->can('brand.delete')) --}}
                                                <a href="{{ url('delete/brand') }}/{{ $item->id }}"><i
                                                        class="fa fa-trash text-danger"> Del </i></a>
                                            {{-- @endif --}}
                                        </td>
                                    </tr>
                                @endif
                                @empty
                                    <tr>
                                        <td colspan="50" class="text-danger"> <strong>{{ Auth::user()->name }} </strong>
                                            You Not Create Any Brands....Please Create a Brand!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                  </div>


              </div>
            </div>
            <div class="col-md-4">
                <div class="panel">
                    <div class="panel-heading">
                        <h4 class="panel-title">Add Brands</h4>
                    </div>
                    <!-- BASIC FORM ELEMENTS -->
                    <!--===================================================-->
                    <div class="panel-body">
                      <form class="form-horizontal"
                          style="border: 1px solid #25A79F; margin-top: 5px; padding: 20px" action="{{ route('BFadd') }}"
                          method="POST" enctype="multipart/form-data">
                          @csrf

                          <input type="number" name="business_ids" value="{{ Session::get('business_id') }}" hidden />
                          <!--Text Input-->
                          <div class="form-group" style="margin-bottom: 10px">
                              <label class="col-md-4 control-label text-danger text-left" style="padding-left: 20px"
                                  for="demo-text-input">Brand Name:</label>
                              <div class="col-md-8">
                                  <input type="text" id="demo-text-input" name="brand_name" class="form-control"
                                      placeholder="Enter Your Category Name">
                                  @error('brand_name')
                                      <small class="help-block text-danger"
                                          style="margin-bottom: 0px">{{ $message }}</small>
                                  @enderror
                              </div>
                          </div>
                          <div class="form-group" style="margin-bottom: 10px">
                              <label class="col-md-4 control-label text-left" style="padding-left: 20px"
                                  for="demo-text-input">Description:</label>
                              <div class="col-md-8">
                                  <textarea placeholder="Message" rows="2" class="form-control" name="brand_description"></textarea>
                                  @error('brand_description')
                                      <small class="help-block text-danger"
                                          style="margin-bottom: 0px">{{ $message }}</small>
                                  @enderror
                              </div>
                          </div>
                          <div class="col-12 text-center" style="padding: 5px">
                              <button class="btn" style="background-color: #25A79F; color: #fff" type="submit">Add
                                  Brands</button>
                          </div>
                      </form>
                    </div>
                </div>
            </div>
          </div>
        </div>
    </div>
@endsection
@section('script')
<script>
    $(document).ready(function() {
      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTable tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
  </script>
@endsection
