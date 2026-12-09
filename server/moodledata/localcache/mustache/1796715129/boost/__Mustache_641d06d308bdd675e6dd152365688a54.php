<?php

class __Mustache_641d06d308bdd675e6dd152365688a54 extends Mustache_Template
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
        $buffer .= $indent . '<div class="alert alert-info">
';
        $buffer .= $indent . '    ';
        $value = $context->find('str');
        $buffer .= $this->section8eff1352aa1d884ea4aae44b37905fbf($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<table id="localplugins" class="flexible table table-striped table-hover admintable generaltable">
';
        $buffer .= $indent . '    <tr>
';
        $value = $context->find('headers');
        $buffer .= $this->section28157785f568bdfa772a4b8c3c55e7eb($context, $indent, $value);
        $buffer .= $indent . '    </tr>
';
        $buffer .= $indent . '
';
        $value = $context->find('rows');
        $buffer .= $this->sectionB96eae8505aaa4272b948428b0f79b50($context, $indent, $value);
        $buffer .= $indent . '</table>
';

        return $buffer;
    }

    private function section8eff1352aa1d884ea4aae44b37905fbf(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'managekopere_proctoringplugins_desc, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'managekopere_proctoringplugins_desc, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section28157785f568bdfa772a4b8c3c55e7eb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <th class="header c0" scope="col">
                {{{.}}}
            </th>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <th class="header c0" scope="col">
';
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->last(), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '            </th>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB96eae8505aaa4272b948428b0f79b50(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <tr>
            <td class="cell">
                {{{name}}}
            </td>
            <td class="cell">
                {{{statushtml}}}
            </td>
            <td class="cell">
                {{{actions}}}
            </td>
            <td class="cell">
                {{{version}}}
            </td>
            <td class="cell">
                {{{uninstall}}}
            </td>
        </tr>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <tr>
';
                $buffer .= $indent . '            <td class="cell">
';
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '            </td>
';
                $buffer .= $indent . '            <td class="cell">
';
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->find('statushtml'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '            </td>
';
                $buffer .= $indent . '            <td class="cell">
';
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->find('actions'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '            </td>
';
                $buffer .= $indent . '            <td class="cell">
';
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->find('version'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '            </td>
';
                $buffer .= $indent . '            <td class="cell">
';
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->find('uninstall'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '            </td>
';
                $buffer .= $indent . '        </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
