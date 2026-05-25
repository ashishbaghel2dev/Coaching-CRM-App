@extends('admin.students.show')

@section('student_content')

@php
function sortIcon($field,$sort,$direction){

if($sort == $field){

return $direction == 'asc'
? '<i class="fa-solid fa-arrow-up"></i>'
: '<i class="fa-solid fa-arrow-down"></i>';

}

return '<i class="fa-solid fa-sort"></i>';
}
@endphp


<section>

    <div class="table-body-main">
        <div class="table-body p-0">
            <div class="fees-heading">
                <h3>Fees</h3>
              <div class="header-btn-box">
              @php
    $unpaidFees = \App\Models\StudentFee::where('student_id', $student->id)
                    ->where('status', 'unpaid')
                    ->count();
@endphp

@if($unpaidFees > 0)
    <a href="{{ route('bills.view', $student->id) }}" class="login-detail-btn">
        Generate Bill
    </a>
@endif
                     <a href="{{ route('fees.create', $student->id) }}"  class="fee-btn"> Update All Bill Status</a>

               
                  <a href="{{ route('fees.create', $student->id) }}"  class="fee-btn"><i class="fa-solid fa-plus"></i> Add New Fees</a>
              </div>
            </div>
            <div class="table-scroll">
                <table class="table align-middle mb-0">

                    <thead class="table-light bg-white">
                        <tr>
                       
                                    <th>

                                <div class="sort-box">
                                    <p>Bill Created </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'created_at','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('created_at',$sort,$direction) !!}
                                        </a></p>
                                </div>
                            </th>
                               <th>

                                <div class="sort-box">
                                    <p>Status </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'status','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('status',$sort,$direction) !!}
                                        </a></p>
                                </div>
                            </th>
                                 <th>
                                <div class="sort-box">
                                    <p>Fees Paid At </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'paid_date','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('paid_date',$sort,$direction) !!}
                                        </a></p>
                                </div>
                            </th>

     <th>

                                <div class="sort-box">
                                    <p>Action </p>
                                    <p></p>
                                </div>

                            </th>
                         
                            <th>
                                <div class="sort-box">
                                    <p>Month </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'fees_of_month','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('fees_of_month',$sort,$direction) !!}
                                        </a></p>
                                </div>
                            </th>
                                 <th>
                                <div class="sort-box">
                                    <p>Amount </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'amount','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('amount',$sort,$direction) !!}
                                        </a>
                                    </p>
                                </div>

                            </th>
                            <th>
                                <div class="sort-box">
                                    <p>Paid</p>
                                    <p></p>
                                </div>
                            </th>
                            <th>
                                <div class="sort-box">
                                    <p>Balance</p>
                                    <p></p>
                                </div>
                            </th>
                          <th>
                                <div class="sort-box">
                                    <p>Discount </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'discount','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('discount',$sort,$direction) !!}
                                        </a>
                                    </p>
                                </div>
                            </th>
                                 <th>
                                <div class="sort-box">
                                    <p>Payment Type</p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'payment_type','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('payment_type',$sort,$direction) !!}
                                        </a>
                                    </p>
                                </div>
                            </th>


                            <th>

                                <div class="sort-box">
                                    <p>Fees Group</p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'fees_group','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('fees_group',$sort,$direction) !!}
                                        </a></p>
                                </div>
                            </th>

                            <th>
                                <div class="sort-box">
                                    <p>Fees Type </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'fees_type','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('fees_type',$sort,$direction) !!}</p>
                                    </a>
                                </div>
                            </th>

                       

                        
                       
                            <th>
                                <div class="sort-box">
                                    <p>Reference </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'payment_reference','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('payment_reference',$sort,$direction) !!}
                                        </a>
                                    </p>
                                </div>
                            </th>

                       

                            <th>
                                <div class="sort-box">
                                    <p>Last Paid </p>
                                    <p><a
                                            href="{{ route('students.fees',['id'=>$student->id,'sort'=>'last_paid','direction'=>$direction=='asc'?'desc':'asc']) }}">
                                            {!! sortIcon('last_paid',$sort,$direction) !!}
                                        </a></p>
                                </div>
                            </th>



                        </tr>
                    </thead>


                    <tbody>

                        @foreach($fees as $fee)

                        <tr>
                             <td>{{ $fee->created_at ? \Carbon\Carbon::parse($fee->created_at)->format('d M Y') : '-' }}</td>

                          


                            <td>

                                @if($fee->status == 'paid')
                                <span class="badge bg-success">Paid</span>

                                @elseif($fee->status == 'partial')
                                <span class="badge bg-warning">Partial Paid</span>

                                @else
                                <span class="badge bg-danger">Due</span>
                                @endif

                            </td>
                              <td>
    @if($fee->status == 'unpaid')
        Not Paid Yet
    @elseif($fee->paid_date)
        {{ \Carbon\Carbon::parse($fee->paid_date)->format('d M Y') }}
    @else
        -
    @endif
</td>
                              <td>
                             <div class="d-flex gap-2">
                                   <a href="{{ route('fees.edit', $fee->id) }}" class="edit-btn px-1 py-1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="Edit Fees">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                    <form action="{{ route('fees.destroy', $fee->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                     <button type="submit"
    onclick="return confirm('Do you want to move the fee to the trash?')"
    class="delete-btn px-1"
    data-bs-toggle="tooltip"
    data-bs-placement="top"
    title="Move Fee to Trash">
    <i class="fa-solid fa-trash"></i>
</button>
                                    </form>
                             </div>
                            </td>
  <td>{{ $fee->fees_of_month }}</td>
       <td>₹{{ number_format($fee->amount,0) }}</td>
       <td class="text-success">₹{{ number_format($fee->paid_amount ?? 0,0) }}</td>
       <td class="{{ ($fee->balance_amount ?? 0) > 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($fee->balance_amount ?? 0,0) }}</td>
   <td>
    {{ $fee->discount < 1 
        ? 'No Discount' 
        : '₹' . number_format($fee->discount, 0) 
    }}
</td>
        <td>
    {{ $fee->status == 'unpaid' ? 'Not Paid Yet' : ($fee->payment_type ?: '-') }}
</td>

                            <td>{{ $fee->fees_group }}</td>

                            <td>{{ $fee->fees_type }}</td>

                          

                     

                           

        

                            <td>{{ $fee->payment_reference }}</td>

                        

                            <td>
                                {{ $fee->last_paid ? $fee->last_paid : 'Not
                                yet' }}
                            </td>



                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>
    </div>


</section>



@endsection
