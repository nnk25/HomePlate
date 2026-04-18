// Centralized client-side validation library
(function(window){
  var Validator = {};

  function setError(el, msg){
    var next = el.nextElementSibling;
    if(next && next.classList.contains('field-error')){
      next.textContent = msg || '';
      next.style.display = msg ? 'block' : 'none';
    } else if(msg){
      var div = document.createElement('div');
      div.className = 'field-error';
      div.textContent = msg;
      el.parentNode.insertBefore(div, el.nextSibling);
    }
  }

  Validator.required = function(value){
    if(value === null || value === undefined) return false;
    if(typeof value === 'string') return value.trim() !== '';
    if(Array.isArray(value)) return value.length > 0;
    return true;
  };

  Validator.minLength = function(value, n){
    if(typeof value !== 'string') return false;
    return value.trim().length >= n;
  };

  Validator.maxLength = function(value, n){
    if(typeof value !== 'string') return false;
    return value.trim().length <= n;
  };

  Validator.isEmail = function(value){
    if(typeof value !== 'string') return false;
    var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(value.trim());
  };

  Validator.isNumericRange = function(value, min, max){
    var n = parseFloat(value);
    if(Number.isNaN(n)) return false;
    if(min !== undefined && n < min) return false;
    if(max !== undefined && n > max) return false;
    return true;
  };

  Validator.isInSet = function(value, set){
    return set.indexOf(value) !== -1;
  };

  Validator.validateFileInput = function(input, opts){
    opts = opts || {};
    var files = input.files;
    if(!files || files.length === 0) return {ok: !opts.required, msg: opts.required ? 'File required' : ''};
    var f = files[0];
    if(opts.types && opts.types.length){
      var ok = opts.types.indexOf(f.type) !== -1;
      if(!ok) return {ok:false, msg: 'Invalid file type'};
    }
    if(opts.maxSize && f.size > opts.maxSize) return {ok:false, msg: 'File is too large'};
    return {ok:true};
  };

  // Validate a form by reading data-val-* attributes
  Validator.validateForm = function(form){
    var valid = true;
    var elements = form.querySelectorAll('[data-val]');
    elements.forEach(function(el){
      var valtype = el.getAttribute('data-val-type');
      var required = el.getAttribute('data-val-required') === 'true';
      var max = el.getAttribute('data-val-max');
      var min = el.getAttribute('data-val-min');
      var pattern = el.getAttribute('data-val-pattern');
      var name = el.getAttribute('name') || el.id || 'field';
      var value = (el.type === 'file') ? el.files : el.value;

      // clear previous
      setError(el, '');

      if(required){
        if(el.type === 'file'){
          if(!value || value.length === 0){ setError(el, 'Required'); valid = false; return; }
        } else if(!Validator.required(value)){
          setError(el, 'Required'); valid = false; return;
        }
      }

      if(valtype === 'email'){
        if(value && !Validator.isEmail(value)){ setError(el, 'Invalid email'); valid = false; return; }
      }

      if(valtype === 'number'){
        var minv = min ? parseFloat(min) : undefined;
        var maxv = max ? parseFloat(max) : undefined;
        if(value && !Validator.isNumericRange(value, minv, maxv)){ setError(el, 'Invalid number'); valid = false; return; }
      }

      if(max){ if(typeof value === 'string' && !Validator.maxLength(value, parseInt(max,10))){ setError(el, 'Too long'); valid = false; return; } }
      if(min){ if(typeof value === 'string' && !Validator.minLength(value, parseInt(min,10))){ setError(el, 'Too short'); valid = false; return; } }

      if(pattern){
        var re = new RegExp(pattern);
        if(value && typeof value === 'string' && !re.test(value)){ setError(el, 'Invalid format'); valid = false; return; }
      }

      if(el.type === 'file'){
        var typesAttr = el.getAttribute('data-val-types');
        var maxSize = el.getAttribute('data-val-maxsize');
        var types = typesAttr ? typesAttr.split(',') : null;
        var ms = maxSize ? parseInt(maxSize, 10) : undefined;
        var res = Validator.validateFileInput(el, {types: types, maxSize: ms, required: required});
        if(!res.ok){ setError(el, res.msg); valid = false; return; }
      }
    });
    return valid;
  };

  Validator.attachToForm = function(form, onValid){
    form.setAttribute('novalidate','novalidate');
    form.addEventListener('submit', function(e){
      if(!Validator.validateForm(form)){
        e.preventDefault();
        e.stopPropagation();
        return false;
      }
      if(typeof onValid === 'function'){
        e.preventDefault();
        onValid(e);
      }
    });
  };

  window.Validator = Validator;
})(window);
