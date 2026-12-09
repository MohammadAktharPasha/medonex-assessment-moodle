<?php

class __Mustache_19c67c3c3e4cbfa6ac80a158712084b6 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="alert alert-warning kopere-password-policy kopere-proctoring-policy-fullscreen mb-3"
';
        $buffer .= $indent . '     data-kopere-fullscreen="container">
';
        $buffer .= $indent . '    <div class="kopere-proctoring-header">
';
        $buffer .= $indent . '        <h3 class="kopere-proctoring-title">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->sectionF90ad037e02d195db3686a9d27b3c07c($context, $indent, $value);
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
        $buffer .= $indent . '        <button type="button"
';
        $buffer .= $indent . '                class="btn btn-secondary"
';
        $buffer .= $indent . '                data-kopere-fullscreen="button">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section41f5ef77c49be6def8d470b85fa68e88($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </button>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="mt-2" data-kopere-fullscreen="status"></div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div id="proctoringpolicy_fullscreen-message" style="display:none;">
';
        $buffer .= $indent . '        ';
        $value = $this->resolveValue($context->find('message'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div id="status-danger" class="text-danger mt-2" style="display:none;"></div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionF90ad037e02d195db3686a9d27b3c07c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'pluginname, proctoringpolicy_fullscreen';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'pluginname, proctoringpolicy_fullscreen';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section41f5ef77c49be6def8d470b85fa68e88(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'button_fullscreen, proctoringpolicy_fullscreen';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'button_fullscreen, proctoringpolicy_fullscreen';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
