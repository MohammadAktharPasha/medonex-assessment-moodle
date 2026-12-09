<?php

class __Mustache_ef82af110664e62d406b491439355234 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="alert alert-warning kopere-password-policy kopere-proctoring-policy-focus mb-3"
';
        $buffer .= $indent . '     data-kopere-policy-card="focus">
';
        $buffer .= $indent . '    <div class="kopere-proctoring-header">
';
        $buffer .= $indent . '        <h3 class="kopere-proctoring-title">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->sectionD5de00bc52146fc1875fe5442deeaf97($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </h3>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="kopere-proctoring-body">
';
        $buffer .= $indent . '        ';
        $value = $this->resolveValue($context->find('start_message'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="kopere-proctoring-footer is-pending">
';
        $buffer .= $indent . '        <label class="kopere-proctoring-accept">
';
        $buffer .= $indent . '            <input type="checkbox"
';
        $buffer .= $indent . '                   data-kopere-policy-ack="focus"
';
        $buffer .= $indent . '                   data-kopere-policy-label="';
        $value = $context->find('str');
        $buffer .= $this->sectionC3e62c53ad1cf2dc2707487997f808d8($context, $indent, $value);
        $buffer .= '">
';
        $buffer .= $indent . '            <span>';
        $value = $context->find('str');
        $buffer .= $this->section104e70ddf861a4fd8e5ab6e8b607eed5($context, $indent, $value);
        $buffer .= '</span>
';
        $buffer .= $indent . '        </label>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="kopere-proctoring-error mt-2"
';
        $buffer .= $indent . '             data-kopere-policy-ack-error
';
        $buffer .= $indent . '             style="display: none;">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section42fe63c5919cebc209d1e564b19a20d3($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div id="proctoringpolicy_focus-message" style="display:none;">
';
        $buffer .= $indent . '        ';
        $value = $this->resolveValue($context->find('message'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionD5de00bc52146fc1875fe5442deeaf97(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'pluginname, proctoringpolicy_focus';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'pluginname, proctoringpolicy_focus';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC3e62c53ad1cf2dc2707487997f808d8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'requirement_label, proctoringpolicy_focus';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'requirement_label, proctoringpolicy_focus';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section104e70ddf861a4fd8e5ab6e8b607eed5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'understand_label, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'understand_label, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section42fe63c5919cebc209d1e564b19a20d3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'understand_error, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'understand_error, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
