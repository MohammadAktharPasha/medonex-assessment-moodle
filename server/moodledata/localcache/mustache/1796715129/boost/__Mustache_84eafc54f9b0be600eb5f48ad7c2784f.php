<?php

class __Mustache_84eafc54f9b0be600eb5f48ad7c2784f extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="local-kopere_dashboard-grid">
';
        $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
        $buffer .= $indent . '        <h2>';
        $value = $context->find('str');
        $buffer .= $this->section968b2ce267efb846147c4f5da7c71539($context, $indent, $value);
        $buffer .= '</h2>
';
        $buffer .= $indent . '        <p class="muted">';
        $value = $context->find('str');
        $buffer .= $this->section5e2f71cba681be5e450a455b2c022630($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        ';
        $value = $this->resolveValue($context->find('formhtml'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <h3>';
        $value = $context->find('str');
        $buffer .= $this->section6dd36b8ac8ebace23eadcee76bd3a584($context, $indent, $value);
        $buffer .= '</h3>
';
        $buffer .= $indent . '        <p class="muted">';
        $value = $context->find('str');
        $buffer .= $this->section94ea03424eaa5df1ac39b9c60132e44a($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '        <table>
';
        $value = $context->find('frontplaceholders');
        $buffer .= $this->section84c6bb79152cf8aeb00462505c28a6f8($context, $indent, $value);
        $buffer .= $indent . '        </table>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <h3>';
        $value = $context->find('str');
        $buffer .= $this->section75ff9f155c9cdc54b21c4bb67679627c($context, $indent, $value);
        $buffer .= '</h3>
';
        $buffer .= $indent . '        <p class="muted">';
        $value = $context->find('str');
        $buffer .= $this->section77dcc610efbdc69a44a91c20d43ef0c1($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '        <table>
';
        $value = $context->find('backplaceholders');
        $buffer .= $this->section84c6bb79152cf8aeb00462505c28a6f8($context, $indent, $value);
        $buffer .= $indent . '        </table>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section968b2ce267efb846147c4f5da7c71539(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcard_settings_title, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcard_settings_title, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5e2f71cba681be5e450a455b2c022630(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcard_settings_description, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcard_settings_description, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6dd36b8ac8ebace23eadcee76bd3a584(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcard_settings_front_variables, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcard_settings_front_variables, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section94ea03424eaa5df1ac39b9c60132e44a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcard_settings_front_variables_desc, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcard_settings_front_variables_desc, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section84c6bb79152cf8aeb00462505c28a6f8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td><code>{{key}}</code></td>
                    <td><strong>{{description}}</strong></td>
                </tr>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <tr>
';
                $buffer .= $indent . '                    <td><code>';
                $value = $this->resolveValue($context->find('key'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</code></td>
';
                $buffer .= $indent . '                    <td><strong>';
                $value = $this->resolveValue($context->find('description'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</strong></td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section75ff9f155c9cdc54b21c4bb67679627c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcard_settings_back_variables, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcard_settings_back_variables, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section77dcc610efbdc69a44a91c20d43ef0c1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcard_settings_back_variables_desc, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcard_settings_back_variables_desc, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
