<?php

class __Mustache_c5736a4e79eab1709189df96875f2fcd extends Mustache_Template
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
        $buffer .= $indent . '<div id="kopere-proctoring-overlay" class="kopere-password-policy kopere-proctoring-dialog">
';
        $buffer .= $indent . '    <div class="kopere-proctoring-header">
';
        $buffer .= $indent . '        <h3 class="kopere-proctoring-title">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->sectionE84825cc5a2cb318d30df7cc36797d44($context, $indent, $value);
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
        $value = $this->resolveValue($context->find('contract_html'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="kopere-proctoring-footer">
';
        $buffer .= $indent . '        <label class="kopere-proctoring-accept">
';
        $buffer .= $indent . '            <input type="checkbox" data-role="contract-accept">
';
        $buffer .= $indent . '            <span>
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section89329a6a94ab252927bb735bc4757d77($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </span>
';
        $buffer .= $indent . '        </label>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="kopere-proctoring-error" data-role="contract-error" style="display: none;">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section2461e68c08f9a02bd90af407af582495($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="kopere-proctoring-proof mt-2"
';
        $buffer .= $indent . '             data-role="proof"
';
        $buffer .= $indent . '             ';
        $value = $context->find('accepted');
        if (empty($value)) {
            
            $buffer .= 'style="display: none;"';
        }
        $buffer .= '>
';
        $buffer .= $indent . '            <a href="';
        $value = $this->resolveValue($context->find('proofurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '"
';
        $buffer .= $indent . '               target="_blank"
';
        $buffer .= $indent . '               rel="noopener"
';
        $buffer .= $indent . '               data-role="proof-link">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section623752badb466f3a0d1e1bd00ac518f3($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </a>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionE84825cc5a2cb318d30df7cc36797d44(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'contract_title, proctoringpolicy_contract';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'contract_title, proctoringpolicy_contract';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section89329a6a94ab252927bb735bc4757d77(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'accept_label, proctoringpolicy_contract';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'accept_label, proctoringpolicy_contract';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2461e68c08f9a02bd90af407af582495(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'error_not_accepted, proctoringpolicy_contract';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'error_not_accepted, proctoringpolicy_contract';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section623752badb466f3a0d1e1bd00ac518f3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'proof_link, proctoringpolicy_contract';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'proof_link, proctoringpolicy_contract';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
