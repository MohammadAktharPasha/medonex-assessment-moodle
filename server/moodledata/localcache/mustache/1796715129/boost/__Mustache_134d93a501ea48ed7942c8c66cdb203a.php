<?php

class __Mustache_134d93a501ea48ed7942c8c66cdb203a extends Mustache_Template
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
        $buffer .= $indent . '    <div style="display:flex; justify-content: space-between; align-items:center;">
';
        $buffer .= $indent . '        <a class="btn btn-secondary" href="';
        $value = $this->resolveValue($context->find('categoriesurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section7467f10a7ad88bc285908940edf809e7($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <table class="table table-striped kopere_dashboard-card-table" style="margin-top: 12px;">
';
        $buffer .= $indent . '        <thead>
';
        $buffer .= $indent . '        <tr>
';
        $buffer .= $indent . '            <th>ID</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section0c779036ecc818c87cdfdaa97260b2d8($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionA8107d2809e38ccdcb40dcfe35d155d4($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>User</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section8d3eccbb5c806e8558e3c097270e7ebe($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>Updated</th>
';
        $buffer .= $indent . '            <th></th>
';
        $buffer .= $indent . '        </tr>
';
        $buffer .= $indent . '        </thead>
';
        $buffer .= $indent . '        <tbody>
';
        $value = $context->find('rows');
        $buffer .= $this->section10b36699ebc2a136144a84c4bdd808dc($context, $indent, $value);
        $value = $context->find('rows');
        if (empty($value)) {
            
            $buffer .= $indent . '            <tr>
';
            $buffer .= $indent . '                <td colspan="7" class="muted">No requests available for you.</td>
';
            $buffer .= $indent . '            </tr>
';
        }
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section7467f10a7ad88bc285908940edf809e7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'categories_title, koperedashboard_requests';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'categories_title, koperedashboard_requests';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0c779036ecc818c87cdfdaa97260b2d8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'request_category, koperedashboard_requests';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'request_category, koperedashboard_requests';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA8107d2809e38ccdcb40dcfe35d155d4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'request_subject, koperedashboard_requests';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'request_subject, koperedashboard_requests';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8d3eccbb5c806e8558e3c097270e7ebe(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'request_status, koperedashboard_requests';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'request_status, koperedashboard_requests';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5e8f909ba4a5c0ea77503d06063065ae(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'view_request, koperedashboard_requests';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'view_request, koperedashboard_requests';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section10b36699ebc2a136144a84c4bdd808dc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{id}}}</td>
                <td>{{{category}}}</td>
                <td>{{{subject}}}</td>
                <td>{{{user}}}</td>
                <td>{{{status}}}</td>
                <td>{{{updated}}}</td>
                <td><a class="btn btn-secondary" href="{{{url}}}">
                    {{#str}}view_request, koperedashboard_requests{{/str}}</a>
                </td>
            </tr>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('category'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('subject'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('user'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('status'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('updated'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td><a class="btn btn-secondary" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                    ';
                $value = $context->find('str');
                $buffer .= $this->section5e8f909ba4a5c0ea77503d06063065ae($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                </td>
';
                $buffer .= $indent . '            </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
