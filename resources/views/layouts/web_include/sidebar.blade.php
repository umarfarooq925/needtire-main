<aside class="inventory-sidebar">
    <div class="widget inventory-widget">
        <div class="inv-widget-title mb-25">
            <h5 class="title">Find Perfect Tire By Size</h5>
        </div>
        <form action="{{ url('search-by-size') }}" class="sidebar-find-car" method="POST">
            @csrf
            <div class="form-grp search-box">
                <select class="form-control" name="width" id="width">
                    <option value='0'>-- Select Width --</option>
                    @foreach (NT::getData()['width'] as $data)
                        <option value="{{ $data->width}}">{{ $data->width}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-grp">
                <select name="ratio" class="form-control" id="ratio">
                    <option value='0'>-- Select Ratio --</option>
                </select>
            </div>

            <div class="form-grp">
                <select name="diameter" class="form-control" id="diameter">
                    <option value='0'>-- Select Rim --</option>
                </select>
            </div>
            <button type="submit" class="btn">Find New Vehicles</button>
        </form>
    </div>
    <div class="widget inventory-widget">
        <div class="inv-widget-title mb-25">
            <h5 class="title">Featured Tires</h5>
        </div>
        <div class="sidebar-fv-active">
            @foreach (NT::getData()['products']  as $item)
            
          

                <div class="sidebar-fv-item" data-background="https://peachtires.tirevault.net/DesktopModules/autobiz_vault/Thumbnail.ashx?IP=/Portals/2/WebSyncImages/{{ $item->image->filename}}">
                    <div class="fv-top-tag">
                        <ul>
                            <li><a href="#">For Sale</a></li>
                            <li><a class="new" href="#">New Tire</a></li>
                        </ul>
                    </div>

                    @php($specifications = $specification->getSpecificationByProductId($item->name))

                    @if(isset($specifications->id))

                    @php( $shipping_price = $shipping_details->where('width', $specifications->width)
                        ->where('ratio',$specifications->ratio)
                        ->where('rim',$specifications->rim)
                        ->first() ) 

                    @endif


                    @if(isset($shipping_price->id))
                        @php($total_price =  NT::calculateTotalPrice($item->price,$shipping_price->price))
                    @else

                    @php($total_price =  NT::calculateTotalPrice($item->price, 0) )
                    
                    @endif

                    <div class="sidebar-fv-content">
                        <h5>${{ $total_price }}</h5>
                        <p><a href="{{ url('product-detail') }}/{{ $item->id }}/{{ $item->name }}">{{ $item->description }}</a></p>
                    </div>
                </div>
            @endforeach


        </div>

    </div>
    <div class="widget inventory-widget">
        <div class="inv-widget-title mb-25">
            <h5 class="title">Subscribe To Our NewsLetter</h5>
        </div>
        <div class="footer-newsletter">
            <form action="{{ url('subscibe-newsletter') }}" method="post">
                @csrf
                <input type="email" name="email" placeholder="Your Mail...">
                <button type="submit"><i class="fas fa-angle-double-right"></i></button>
            </form>
        </div>
    </div>
</aside>
