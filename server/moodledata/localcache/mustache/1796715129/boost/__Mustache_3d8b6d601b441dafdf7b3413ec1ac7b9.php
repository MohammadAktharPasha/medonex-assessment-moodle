<?php

class __Mustache_3d8b6d601b441dafdf7b3413ec1ac7b9 extends Mustache_Template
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
        $buffer .= $indent . '    <div style="display:flex; justify-content: space-between; align-items:center; gap: 8px;">
';
        $buffer .= $indent . '        <div>
';
        $buffer .= $indent . '            <a class="btn btn-primary" href="';
        $value = $this->resolveValue($context->find('newurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">';
        $value = $context->find('str');
        $buffer .= $this->section08fc4b587ab5856ad17ad26fcdc64856($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '            <a class="btn btn-secondary" href="';
        $value = $this->resolveValue($context->find('signaturesurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">';
        $value = $context->find('str');
        $buffer .= $this->sectionF2a51134dec24dfcd2a1f075c4b91059($context, $indent, $value);
        $buffer .= '</a>
';
        $buffer .= $indent . '        </div>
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
        $buffer .= $this->sectionE0cbfb3f685fa57a5c04dfda4e2b0ed3($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section1760fdd8807f58713a87a7a3f1c80694($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section6d706231873730ec33cf07f718a22cb9($context, $indent, $value);
        $buffer .= '</th>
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
        $buffer .= $this->sectionBa7b8aaedc45f0d4fc4be64a5693e40e($context, $indent, $value);
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section08fc4b587ab5856ad17ad26fcdc64856(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'newcontract, koperedashboard_contracts';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'newcontract, koperedashboard_contracts';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF2a51134dec24dfcd2a1f075c4b91059(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                viewsignatures, koperedashboard_contracts';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                viewsignatures, koperedashboard_contracts';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE0cbfb3f685fa57a5c04dfda4e2b0ed3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'field_name, koperedashboard_contracts';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'field_name, koperedashboard_contracts';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1760fdd8807f58713a87a7a3f1c80694(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'field_active, koperedashboard_contracts';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'field_active, koperedashboard_contracts';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6d706231873730ec33cf07f718a22cb9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'modified';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'modified';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0d56240b217f929d4677ce34bb80d3a8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'yes';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'yes';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6eb1e95349f3bffbc8f642de6a4304c4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        <span class="kopere_dashboard-card-badge">
                            {{#str}}yes{{/str}}
                        </span>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        <span class="kopere_dashboard-card-badge">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->section0d56240b217f929d4677ce34bb80d3a8($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </span>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD0ac7f20e9de08dda74d7d5716455c77(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'no';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'no';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionAa10bae5bdeafc79913a5e7e3b724d09(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'editcontract, koperedashboard_contracts';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'editcontract, koperedashboard_contracts';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section146bfdf3171fe8e616dce5c79a675cb1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'viewsignatures, koperedashboard_contracts';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'viewsignatures, koperedashboard_contracts';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section74432280f89e6d69d651835f40d7d391(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'deletecontract, koperedashboard_contracts';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'deletecontract, koperedashboard_contracts';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBa7b8aaedc45f0d4fc4be64a5693e40e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{id}}}</td>
                <td>{{{name}}}</td>
                <td>
                    {{#active}}
                        <span class="kopere_dashboard-card-badge">
                            {{#str}}yes{{/str}}
                        </span>
                    {{/active}}
                    {{^active}}
                        <span class="kopere_dashboard-card-badge">
                            {{#str}}no{{/str}}
                        </span>
                    {{/active}}
                </td>
                <td>{{{modified}}}</td>
                <td class="text-nowrap">
                    <a class="btn btn-secondary" href="{{{editurl}}}">
                        {{#str}}editcontract, koperedashboard_contracts{{/str}}</a>
                    <a class="btn btn-secondary" href="{{{signaturesurl}}}">
                        {{#str}}viewsignatures, koperedashboard_contracts{{/str}}</a>
                    <a class="btn btn-danger" href="{{{deleteurl}}}">
                        {{#str}}deletecontract, koperedashboard_contracts{{/str}}</a>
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
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>
';
                $value = $context->find('active');
                $buffer .= $this->section6eb1e95349f3bffbc8f642de6a4304c4($context, $indent, $value);
                $value = $context->find('active');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                        <span class="kopere_dashboard-card-badge">
';
                    $buffer .= $indent . '                            ';
                    $value = $context->find('str');
                    $buffer .= $this->sectionD0ac7f20e9de08dda74d7d5716455c77($context, $indent, $value);
                    $buffer .= '
';
                    $buffer .= $indent . '                        </span>
';
                }
                $buffer .= $indent . '                </td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('modified'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td class="text-nowrap">
';
                $buffer .= $indent . '                    <a class="btn btn-secondary" href="';
                $value = $this->resolveValue($context->find('editurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->sectionAa10bae5bdeafc79913a5e7e3b724d09($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                    <a class="btn btn-secondary" href="';
                $value = $this->resolveValue($context->find('signaturesurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->section146bfdf3171fe8e616dce5c79a675cb1($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                    <a class="btn btn-danger" href="';
                $value = $this->resolveValue($context->find('deleteurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->section74432280f89e6d69d651835f40d7d391($context, $indent, $value);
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
