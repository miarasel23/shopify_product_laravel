@extends('layouts.app')

@section('content')
 <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Product List</h3>
              </div>



               <!-- /.card-header -->
                  <div class="card-body" style="margin-top: 10px; margin-bottom: 10px;">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th style="width: 10px">SN</th>
                          <th>Product Name</th>
                          <th>Product Image</th>
                          <th>Product Price</th>
                          <th>Product View</th>
                          <th style="width: 40px">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($products as $key => $product)
                        <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $product->product_name }}</td>
                        <td>
                            <img
                                src="{{ url('assets/img/'.$product->image_url) }}"
                                alt="{{ $product->name }}"
                                width="100"
                                height="80"
                                style="object-fit: cover; border-radius: 5px;"
                            >
                        </td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->views_count }}</td>
                        <td><span class="badge bg-success">Active</span></td>
                    </tr>
                      @endforeach
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
            </div>
            <!--end::Row-->
          </div>
@endsection
