@props(['plantillas', 'edit' => false])
@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/src/tagify/tagify.css') }}">
@Vite('resources/src/assets/css/light/scrollspyNav.css')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/light/tagify/custom-tagify.css') }}">
@Vite('resources/src/assets/css/light/scrollspyNav.css')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/dark/tagify/custom-tagify.css') }}">
@endpush

<input type="text" id="certificado" name="certificado" placeholder="Seleccion un certificado" {{ $attributes }} />

@push('scripts')
<script src="{{ asset('plugins/src/tagify/tagify.min.js') }}"></script>
<script>
window.storage = '{{ url('storage') }}'
window.testUrl = '{{ url('certificados/test') }}'
var inputElm = document.querySelector('input[name=certificado]');

function tagTemplate(tagData){
    return `
        <tag title=""
                contenteditable='false'
                spellcheck='false'
                tabIndex="-1"
                class="tagify__tag ${tagData.class ? tagData.class : ""}"
                ${this.getAttributes(tagData)}>
            <x title='' class='tagify__tag__removeBtn' role='button' aria-label='remove tag'></x>
            <div>
                <div class='tagify__tag__avatar-wrap'>
                    <a href="${window.testUrl+'/'+tagData.value}" target="_blank"><img onerror="this.style.visibility='hidden'" src="${window.storage+'/'+tagData.imagen}"></a>
                </div>
                <span class='tagify__tag-text'>${tagData.nombre}</span>
            </div>
        </tag>
    `
}

function suggestionItemTemplate(tagData){
    return `
        <div ${this.getAttributes(tagData)}
            class='tagify__dropdown__item ${tagData.class ? tagData.class : ""}'
            tabindex="0"
            role="option">
            ${ tagData.imagen ? `
            <div class='tagify__dropdown__item__avatar-wrap'>
                    <a href="${window.testUrl+'/'+tagData.value}" target="_blank"><img onerror="this.style.visibility='hidden'" src="${window.storage+'/'+tagData.imagen}"></a>
            </div>` : ''
            }
            <strong>${tagData.nombre}</strong>
        </div>
    `
}

// initialize Tagify on the above input node reference
var usrList = new Tagify(inputElm, {
    tagTextProp: 'nombre', // very important since a custom template is used with this property as text
    enforceWhitelist: true,
    skipInvalid: true, // do not remporarily add invalid tags
    maxTags: 1,
    dropdown: {
        closeOnSelect: true,
        enabled: 0,
        classname: 'users-list',
        searchKeys: ['nombre', 'email']  // very important to set by which keys to search for suggesttions when typing
    },
    templates: {
        tag: tagTemplate,
        dropdownItem: suggestionItemTemplate
    },
    whitelist: @json($plantillas)
})

// Handle events
usrList.on("add", function () {
    if (usrList.value.length >= 1) {
    usrList.DOM.input.style.display = "none"; // Hide the input when a tag is added
    }
});

usrList.on("remove", function () {
    if (usrList.value.length === 0) {
    usrList.DOM.input.style.display = ""; // Show the input when all tags are removed
    }
});

</script>
@endpush