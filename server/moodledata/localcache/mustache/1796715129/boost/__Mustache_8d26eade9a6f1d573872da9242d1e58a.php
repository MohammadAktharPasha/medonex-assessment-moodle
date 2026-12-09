<?php

class __Mustache_8d26eade9a6f1d573872da9242d1e58a extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card">
';
        $value = $context->find('hasphoto');
        $buffer .= $this->section8bcda793e22181505fb94b0f2e9d9650($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <p class="mt-3">';
        $value = $context->find('str');
        $buffer .= $this->sectionD379e2c989bdbf63a22f03f31d5a6ee4($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '    <form action="';
        $value = $this->resolveValue($context->find('revokeurl'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '" method="post">
';
        $buffer .= $indent . '        <input type="hidden" name="userid" value="';
        $value = $this->resolveValue($context->find('userid'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '        <input type="hidden" name="sesskey" value="';
        $value = $this->resolveValue($context->find('sesskey'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '        <input type="hidden" name="revoke" value="1">
';
        $buffer .= $indent . '        <button type="submit" class="btn btn-outline-danger">';
        $value = $context->find('str');
        $buffer .= $this->sectionDaf2a6c69e648bef28f5f85e2f1095fa($context, $indent, $value);
        $buffer .= '</button>
';
        $buffer .= $indent . '    </form>
';
        $buffer .= $indent . '
';
        $value = $context->find('hasphoto');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-danger" role="alert">
';
            $buffer .= $indent . '            ';
            $value = $this->resolveValue($context->find('message'), $context);
            $buffer .= ($value === null ? '' : $value);
            $buffer .= '
';
            $buffer .= $indent . '        </div>
';
            $buffer .= $indent . '
';
            $buffer .= $indent . '        <div class="mb-3">
';
            $buffer .= $indent . '            <a href="';
            $value = $this->resolveValue($context->find('editurl'), $context);
            $buffer .= ($value === null ? '' : $value);
            $buffer .= '" class="btn btn-primary" target="_blank">
';
            $buffer .= $indent . '                ';
            $value = $this->resolveValue($context->find('editlabel'), $context);
            $buffer .= ($value === null ? '' : $value);
            $buffer .= '
';
            $buffer .= $indent . '            </a>
';
            $buffer .= $indent . '        </div>
';
        }
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section2ed2e8cdb5d6f8992f7b109e488fbbf9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <form action="{{generateurl}}" method="post" target="_blank">
                    <input type="hidden" name="userid" value="{{userid}}">
                    <input type="hidden" name="sesskey" value="{{sesskey}}">
                    <button type="submit" class="btn btn-primary mt-4">{{generatelabel}}</button>
                </form>
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                <form action="';
                $value = $this->resolveValue($context->find('generateurl'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" method="post" target="_blank">
';
                $buffer .= $indent . '                    <input type="hidden" name="userid" value="';
                $value = $this->resolveValue($context->find('userid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                    <input type="hidden" name="sesskey" value="';
                $value = $this->resolveValue($context->find('sesskey'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '                    <button type="submit" class="btn btn-primary mt-4">';
                $value = $this->resolveValue($context->find('generatelabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</button>
';
                $buffer .= $indent . '                </form>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBf32245db121334f21b2c89ac3ae1148(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcardvalidationdisabled, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcardvalidationdisabled, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8bcda793e22181505fb94b0f2e9d9650(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="mb-3">
            <div>{{fullname}}</div>
            <div>{{email}}</div>
            <div>CPF: {{cpf}}</div>
            {{#validationenabled}}
                <form action="{{generateurl}}" method="post" target="_blank">
                    <input type="hidden" name="userid" value="{{userid}}">
                    <input type="hidden" name="sesskey" value="{{sesskey}}">
                    <button type="submit" class="btn btn-primary mt-4">{{generatelabel}}</button>
                </form>
            {{/validationenabled}}
            {{^validationenabled}}
                <p class="alert alert-info">{{#str}}studentcardvalidationdisabled, koperedashboard_attest{{/str}}</p>
            {{/validationenabled}}
        </div>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <div class="mb-3">
';
                $buffer .= $indent . '            <div>';
                $value = $this->resolveValue($context->find('fullname'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '            <div>';
                $value = $this->resolveValue($context->find('email'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $buffer .= $indent . '            <div>CPF: ';
                $value = $this->resolveValue($context->find('cpf'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</div>
';
                $value = $context->find('validationenabled');
                $buffer .= $this->section2ed2e8cdb5d6f8992f7b109e488fbbf9($context, $indent, $value);
                $value = $context->find('validationenabled');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                <p class="alert alert-info">';
                    $value = $context->find('str');
                    $buffer .= $this->sectionBf32245db121334f21b2c89ac3ae1148($context, $indent, $value);
                    $buffer .= '</p>
';
                }
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD379e2c989bdbf63a22f03f31d5a6ee4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcardvalidationrenew, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcardvalidationrenew, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDaf2a6c69e648bef28f5f85e2f1095fa(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'studentcardvalidationrevoke, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'studentcardvalidationrevoke, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
