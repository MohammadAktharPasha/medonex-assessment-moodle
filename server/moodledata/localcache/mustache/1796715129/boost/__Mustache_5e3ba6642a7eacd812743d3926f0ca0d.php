<?php

class __Mustache_5e3ba6642a7eacd812743d3926f0ca0d extends Mustache_Template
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
        $buffer .= $indent . '    <form method="get">
';
        $buffer .= $indent . '        <div class="form-group">
';
        $buffer .= $indent . '            <label>';
        $value = $context->find('str');
        $buffer .= $this->section829686684ac6cecac76d44b9000c78a4($context, $indent, $value);
        $buffer .= '</label>
';
        $buffer .= $indent . '            <input type="text" class="form-control" name="q" value="';
        $value = $this->resolveValue($context->find('q'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="form-group">
';
        $buffer .= $indent . '            <label>';
        $value = $context->find('str');
        $buffer .= $this->section3ae3659930d6d5b1854c3b310106b80b($context, $indent, $value);
        $buffer .= '</label>
';
        $buffer .= $indent . '            <input type="text" class="form-control" name="component" value="';
        $value = $this->resolveValue($context->find('component'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="form-group">
';
        $buffer .= $indent . '            <label>';
        $value = $context->find('str');
        $buffer .= $this->sectionA4b702154102aaaa21462d1978369d32($context, $indent, $value);
        $buffer .= '</label>
';
        $buffer .= $indent . '            <input type="number" class="form-control" name="userid" value="';
        $value = $this->resolveValue($context->find('userid'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <button class="btn btn-secondary" type="submit">';
        $value = $context->find('str');
        $buffer .= $this->section18b10046853d643f07f70d74813ecb6b($context, $indent, $value);
        $buffer .= '</button>
';
        $buffer .= $indent . '    </form>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $buffer .= $indent . '    <table class="table table-striped kopere_dashboard-card-table">
';
        $buffer .= $indent . '        <thead>
';
        $buffer .= $indent . '        <tr>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionBdf265ea14a730d03be2dcaf46345da1($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section3ae3659930d6d5b1854c3b310106b80b($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section0e280698ee1381288fd131195c7741f5($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionA4b702154102aaaa21462d1978369d32($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section414cd9a70b18b1e2a7ee2ff6e00393ea($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '        </tr>
';
        $buffer .= $indent . '        </thead>
';
        $buffer .= $indent . '        <tbody>
';
        $value = $context->find('rows');
        $buffer .= $this->section873252e5ee2a9e2c5ea52395ef8fb824($context, $indent, $value);
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section829686684ac6cecac76d44b9000c78a4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_search, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_search, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3ae3659930d6d5b1854c3b310106b80b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_component, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_component, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA4b702154102aaaa21462d1978369d32(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_user, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_user, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section18b10046853d643f07f70d74813ecb6b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_filter, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_filter, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBdf265ea14a730d03be2dcaf46345da1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_time, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_time, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0e280698ee1381288fd131195c7741f5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_action, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_action, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section414cd9a70b18b1e2a7ee2ff6e00393ea(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_description, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_description, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section873252e5ee2a9e2c5ea52395ef8fb824(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{time}}}</td>
                <td>{{{component}}}</td>
                <td>{{{action}}}</td>
                <td>{{{user}}}</td>
                <td>{{{description}}}</td>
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
                $value = $this->resolveValue($context->find('time'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('component'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('action'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('user'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('description'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '            </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
