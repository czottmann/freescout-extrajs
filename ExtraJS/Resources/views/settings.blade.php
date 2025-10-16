<form class="form-horizontal margin-top" method="POST" action="">
    {{ csrf_field() }}

    <div id="js-blocks-container">
        @php
            $js_blocks = $settings['extrajs.js_blocks'] ?? [];
            if (empty($js_blocks)) {
                $js_blocks = [['title' => '', 'code' => '']];
            }
        @endphp

        @foreach($js_blocks as $index => $block)
            <div class="js-block-panel panel panel-default" data-index="{{ $index }}">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-sm-6">
                            <input
                                type="text"
                                class="form-control block-title"
                                name="settings[extrajs.js_blocks][{{ $index }}][title]"
                                placeholder="Block title (e.g., 'UI Enhancements')"
                                value="{{ $block['title'] ?? '' }}"
                            />
                        </div>
                        <div class="col-sm-6 text-right">
                            @if($loop->index > 0)
                                <button type="button" class="btn btn-sm btn-danger remove-block">
                                    <i class="glyphicon glyphicon-trash"></i> Remove
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <textarea
                        class="form-control extrajs-textarea block-code"
                        name="settings[extrajs.js_blocks][{{ $index }}][code]"
                        rows="8"
                        placeholder="// Enter your JavaScript code here"
                    >{{ ($block['code'] ?? '') . "\n" }}</textarea>
                </div>
            </div>
        @endforeach
    </div>

    <div class="form-group margin-top">
        <div class="col-sm-12">
            <button type="button" id="add-js-block" class="btn btn-default">
                <i class="glyphicon glyphicon-plus"></i> Add JS Block
            </button>
        </div>
    </div>

    <div class="form-group margin-top margin-bottom">
        <div class="col-sm-12">
            <button type="submit" class="btn btn-primary">
                {{ __('Save') }}
            </button>
        </div>
    </div>
</form>

<style>
.extrajs-textarea {
    font-family: monospace;
    font-size: 1em;
    min-height: 200px;
    resize: vertical;
}

.js-block-panel {
    margin-bottom: 15px;
    border: 1px solid #ddd;
}

.js-block-panel .panel-heading {
    background-color: #f5f5f5;
    padding: 10px 15px;
}

.js-block-panel .panel-body {
    padding: 15px;
}

.block-title {
    font-weight: bold;
}

.remove-block {
    margin-top: 2px;
}
</style>

<script nonce="{{ \Helper::cspNonce() }}">
document.addEventListener('DOMContentLoaded', function() {
    let blockIndex = {{ count($js_blocks) }};

    // Add new block
    document.getElementById('add-js-block').addEventListener('click', function() {
        const container = document.getElementById('js-blocks-container');
        const newBlock = document.createElement('div');
        newBlock.className = 'js-block-panel panel panel-default';
        newBlock.dataset.index = blockIndex;

        newBlock.innerHTML = `
            <div class="panel-heading">
                <div class="row">
                    <div class="col-sm-6">
                        <input
                            type="text"
                            class="form-control block-title"
                            name="settings[extrajs.js_blocks][${blockIndex}][title]"
                            placeholder="Block title (e.g., 'UI Enhancements')"
                            value=""
                        />
                    </div>
                    <div class="col-sm-6 text-right">
                        <button type="button" class="btn btn-sm btn-danger remove-block">
                            <i class="glyphicon glyphicon-trash"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <textarea
                    class="form-control extrajs-textarea block-code"
                    name="settings[extrajs.js_blocks][${blockIndex}][code]"
                    rows="8"
                    placeholder="// Enter your JavaScript code here"
                ></textarea>
            </div>
        `;

        container.appendChild(newBlock);
        blockIndex++;
    });

    // Remove block
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-block')) {
            e.preventDefault();
            const block = e.target.closest('.js-block-panel');
            block.remove();
        }
    });
});
</script>
