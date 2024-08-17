@extends('admin.layouts.master')
@section('title')
    Add New {{$page_heading}}
@endsection
@section('content')
@php
    $hidecheck_arr = [];
    $rp_arr = [];
@endphp
<div class="page_content">
   <form action="{{ route('supanel.role.store') }}" method="POST" enctype="multipart/form-data">
      <div class="row">
         <div class="col-md-12">
            <div class="card">
               <div class="card-body">
                  <div class="form-group col-md-12">
                     <label for="name">Name<span class="text-red">*</span></label>
                     <input name="name" id="name"
                        class="form-control @error('name') is-invalid @enderror" type="text" value="{{ old('name') }}" >
                     @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>  
                   <div class="form-row">
                        <?php
                            foreach($permissionLists as $key=>$val){
                                $group_name = $key;
                                $group_heading = ucwords(str_replace('_', ' ', $key));                                
                                $hide_maincheck = false;
                                if(in_array($group_name, $hidecheck_arr)){
                                    $hide_maincheck = true;
                                } 
                                $group_id = (!$hide_maincheck) ? $val['manage'] : '';                               
                                $this_str = '<div class="col-md-6">
                                    <div class="card card-closest elevation-5 border">
                                    <div class="card-header bg-default">
                                        <div class="custom-control custom-control-alternative custom-checkbox">';
                                            if(!$hide_maincheck) $this_str .= '<input type="checkbox" class="custom-control-input" name="prev['.$group_name.'.manage]" id="prev_'.$group_name.'_manage" value="'.$group_id.'"'.( in_array($group_id, $rp_arr) ? ' checked' : '' ).' />';
                                            $this_str .= '<label class="'.( !$hide_maincheck ? 'custom-control-label ' : '' ).'text-white" for="prev_'.$group_name.'_manage">'.$group_heading.'</label>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">';
                                            foreach($val as $tpk=>$tpr){
                                                $permission_name = $tpk;
                                                $permission_heading = ucwords(str_replace('_', ' ', $tpk));
                                                $permission_id = $tpr;
                                                if($permission_name!='manage'){
                                                    $this_str .= '<div class="col-lg-3 col-sm-6 my-2">
                                                        <div class="custom-control custom-control-alternative custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="prev_'.$group_name.'_'.$permission_name.'" name="prev['.$group_name.'.'.$permission_name.']" value="'.$permission_id.'"'.( in_array($permission_id, $rp_arr) ? ' checked' : '' ).' />
                            
                                                            <label class="custom-control-label" for="prev_'.$group_name.'_'.$permission_name.'">'.$permission_heading.'</label>
                                                        </div>
                                                    </div>';
                                                }
                                            }
                                        $this_str .= '</div>
                                    </div>
                                </div>
                                </div>';

                                echo $this_str;
                            }
                        ?>                        
                    </div>          
                  <div class="button-bottom float-right">
                     <a href="{{route('supanel.role.index')}}" class="btn btn-secondary">Cancel</a>
                     <button type="submit" class="btn btn-primary">save</button>
                  </div>
               </div>
            </div>
         </div>
      </div>
      @csrf
   </form>
</div>
@endsection
@section('script')
<script type="text/javascript">
$(function(){
    $('.card-closest .card-body input[type="checkbox"]').click(function(e){
        $(this).closest('.card-closest').find('.card-header input[type="checkbox"]').prop('checked', true);
    });

    $('.card-closest .card-header input[type="checkbox"]').click(function(e){
        var is_checked = $(this).prop('checked');
        $(this).closest('.card-closest').find('.card-body input[type="checkbox"]').prop('checked', is_checked);
    });
});
</script>
@endsection