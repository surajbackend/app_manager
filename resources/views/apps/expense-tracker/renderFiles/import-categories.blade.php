@forelse ($data['data'] as $item)
    @php
        $collapseId = 'collapseItem' . $item['_id'];
        $headingId  = 'headingItem' . $item['_id'];
    @endphp

    @if ($bookId != $item['_id'])
        <div class="card">
            <div class="card-header" id="{{ $headingId }}">
                <h5 class="mb-0">
                    <button class="btn btn-link"
                        data-toggle="collapse"
                        data-target="#{{ $collapseId }}"
                        aria-expanded="false"
                        aria-controls="{{ $collapseId }}">
                        {{ $item['title'] }}
                    </button>
                </h5>
            </div>

            <div id="{{ $collapseId }}"
                 class="collapse"
                 aria-labelledby="{{ $headingId }}"
                 data-parent="#accordion">

                <div class="card-body">
                    <div class="checkbox-wrapper">

                        @forelse ($item['categories'] as $category)
                            @php
                                $checkId = 'categoryCheck' . $item['_id'] . '_' . $loop->index;
                            @endphp

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox"
                                    name="import_category[]"
                                    class="custom-control-input"
                                    id="{{ $checkId }}"
                                    value="{{ $category['name'] }}">

                                <label class="custom-control-label" for="{{ $checkId }}">
                                    {{ $category['name'] }}
                                </label>
                            </div>
                        @empty
                            <p class="text-center mb-0">No categories available.</p>
                        @endforelse

                    </div>
                </div>
            </div>
        </div>
    @endif
@empty
    <p>No data available.</p>
@endforelse