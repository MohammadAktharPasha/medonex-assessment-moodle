<?php

class __Mustache_35944b53b27d47e8923f8ce8d55b7a02 extends Mustache_Template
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
        $buffer .= $indent . '    <div style="display:flex; flex-wrap:wrap; justify-content: space-between; align-items:center; gap: 8px;">
';
        $buffer .= $indent . '        <div style="display:flex; flex-wrap:wrap; gap: 8px;">
';
        $buffer .= $indent . '            <a class="btn btn-primary" href="';
        $value = $this->resolveValue($context->find('newurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section47d4f2209d41c8b12c10e57d8153c8cd($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </a>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <table class="table table-striped local-kopere_dashboard-table" style="margin-top: 12px;">
';
        $buffer .= $indent . '        <thead>
';
        $buffer .= $indent . '        <tr>
';
        $buffer .= $indent . '            <th>ID</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section1cb027a0a3b86e486344799738f55f2e($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section5f204e7d6a3f1d5dcb7df1851e5413ae($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionB0bc925198ebe770d7c4cd0fc003069f($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section8145096ef7a383fb8df8c11318cb07be($context, $indent, $value);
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
        $buffer .= $this->section412826258b3991e52f471a281a0b54ac($context, $indent, $value);
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section47d4f2209d41c8b12c10e57d8153c8cd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'new_template, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'new_template, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1cb027a0a3b86e486344799738f55f2e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'field_name, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'field_name, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5f204e7d6a3f1d5dcb7df1851e5413ae(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'field_validmonths, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'field_validmonths, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB0bc925198ebe770d7c4cd0fc003069f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'field_allcourses, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'field_allcourses, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8145096ef7a383fb8df8c11318cb07be(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'field_active, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'field_active, koperedashboard_attest';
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

    private function sectionC7f5ab598ec0f5bf06764dba9386b6ce(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        {{#str}}yes{{/str}}
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->section0d56240b217f929d4677ce34bb80d3a8($context, $indent, $value);
                $buffer .= '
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

    private function section9a35b3bf6b333b85f0850dd96aec60ac(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'all_issues_button, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'all_issues_button, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF09705cc607af4f9590fa88c6640c43c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'edit_template, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'edit_template, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD375ef1a73c789976b567a26f46421aa(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'delete_template, koperedashboard_attest';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'delete_template, koperedashboard_attest';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section412826258b3991e52f471a281a0b54ac(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{id}}}</td>
                <td>{{{name}}}</td>
                <td>{{{validmonths}}}</td>
                <td>
                    {{#allcourses}}
                        {{#str}}yes{{/str}}
                    {{/allcourses}}
                    {{^allcourses}}
                        {{#str}}no{{/str}}
                    {{/allcourses}}
                </td>
                <td>
                    {{#active}}
                        {{#str}}yes{{/str}}
                    {{/active}}
                    {{^active}}
                        {{#str}}no{{/str}}
                    {{/active}}
                </td>
                <td style="white-space: nowrap;">
                    <a class="btn btn-secondary" href="{{{allissuesurl}}}">
                        {{#str}}all_issues_button, koperedashboard_attest{{/str}}</a>
                    <a class="btn btn-secondary" href="{{{editurl}}}">
                        {{#str}}edit_template, koperedashboard_attest{{/str}}</a>
                    <a class="btn btn-danger" href="{{{delurl}}}">
                        {{#str}}delete_template, koperedashboard_attest{{/str}}</a>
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
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('validmonths'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>
';
                $value = $context->find('allcourses');
                $buffer .= $this->sectionC7f5ab598ec0f5bf06764dba9386b6ce($context, $indent, $value);
                $value = $context->find('allcourses');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                        ';
                    $value = $context->find('str');
                    $buffer .= $this->sectionD0ac7f20e9de08dda74d7d5716455c77($context, $indent, $value);
                    $buffer .= '
';
                }
                $buffer .= $indent . '                </td>
';
                $buffer .= $indent . '                <td>
';
                $value = $context->find('active');
                $buffer .= $this->sectionC7f5ab598ec0f5bf06764dba9386b6ce($context, $indent, $value);
                $value = $context->find('active');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                        ';
                    $value = $context->find('str');
                    $buffer .= $this->sectionD0ac7f20e9de08dda74d7d5716455c77($context, $indent, $value);
                    $buffer .= '
';
                }
                $buffer .= $indent . '                </td>
';
                $buffer .= $indent . '                <td style="white-space: nowrap;">
';
                $buffer .= $indent . '                    <a class="btn btn-secondary" href="';
                $value = $this->resolveValue($context->find('allissuesurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->section9a35b3bf6b333b85f0850dd96aec60ac($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                    <a class="btn btn-secondary" href="';
                $value = $this->resolveValue($context->find('editurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->sectionF09705cc607af4f9590fa88c6640c43c($context, $indent, $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                    <a class="btn btn-danger" href="';
                $value = $this->resolveValue($context->find('delurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->sectionD375ef1a73c789976b567a26f46421aa($context, $indent, $value);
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
