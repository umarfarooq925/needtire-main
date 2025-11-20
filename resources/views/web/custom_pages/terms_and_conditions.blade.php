@extends('layouts.web_layout')

@section('content')

<!-- Company Overview section START -->
<section class="container-fluid inner-Page" style="margin-top: 10rem">
    <div class="card-panel">
        <div class="media wow fadeInUp" data-wow-duration="1s">
            <div class="companyIcon">
            </div>
            <div class="media-body">

            @php
                $page_body = html_entity_decode($page->body);
            echo $page_body;
        @endphp 
            
            </div>

        </div>
    </div>
    <div class="clearfix"></div>
</section>
@endsection

@section('script')

<script>


</script>

@endsection