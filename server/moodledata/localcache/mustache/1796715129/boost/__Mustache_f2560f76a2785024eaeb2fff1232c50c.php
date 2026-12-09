<?php

class __Mustache_f2560f76a2785024eaeb2fff1232c50c extends Mustache_Template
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
        $buffer .= $indent . '<div class="kopere_dashboard-card">
';
        $buffer .= $indent . '    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
';
        $value = $context->find('hasexecute');
        $buffer .= $this->sectionF1285da3573c31cf9e2f6e9234c8111b($context, $indent, $value);
        $buffer .= $indent . '        <div>
';
        $buffer .= $indent . '            <div style="display:flex; justify-content:flex-end; margin-bottom:16px;">
';
        $buffer .= $indent . '                <a class="btn btn-primary" href="';
        $value = $this->resolveValue($context->find('runurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '                    ';
        $value = $context->find('str');
        $buffer .= $this->section44158cceb664130e37992e09af99d619($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '                </a>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $value = $context->find('hasexecute');
        $buffer .= $this->section26b15e6339a68103debb937bc5099180($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top:16px;">
';
        $buffer .= $indent . '    <h5>';
        $value = $context->find('str');
        $buffer .= $this->sectionF340234d0f3552f20f2310786baa2b84($context, $indent, $value);
        $buffer .= '</h5>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <table class="table table-striped kopere_dashboard-card-table" style="margin-top:12px;">
';
        $buffer .= $indent . '        <thead>
';
        $buffer .= $indent . '        <tr>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section6306bfcfe0cc6eeabd35d876225c0ff5($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionDbffe054d74c572a121b829e99e7779a($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '        </tr>
';
        $buffer .= $indent . '        </thead>
';
        $buffer .= $indent . '        <tbody>
';
        $value = $context->find('environment');
        $buffer .= $this->sectionE16ee6a8254af102992ce4a23fffeacc($context, $indent, $value);
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top:16px;">
';
        $buffer .= $indent . '    <h5>';
        $value = $context->find('str');
        $buffer .= $this->section7bd2124d2943dcfc9a1b089d8fab53f3($context, $indent, $value);
        $buffer .= '</h5>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <p class="text-muted">';
        $value = $context->find('str');
        $buffer .= $this->section6acb68988e6d77de8ac9af1d738f0dd8($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <table class="table table-striped kopere_dashboard-card-table" style="margin-top:12px;">
';
        $buffer .= $indent . '        <thead>
';
        $buffer .= $indent . '        <tr>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section6306bfcfe0cc6eeabd35d876225c0ff5($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionDbffe054d74c572a121b829e99e7779a($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionE8e1ed2e7706f040e465f9d913eed27e($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionE85e9a06c20c96be1a4a42ecb034dd4b($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '        </tr>
';
        $buffer .= $indent . '        </thead>
';
        $buffer .= $indent . '        <tbody>
';
        $value = $context->find('checks');
        $buffer .= $this->section7eaa4f7cd7abbec6191e7c3c7ff9a5c9($context, $indent, $value);
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionA9a3977fb67b156806d023cd88669f6b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'summary_title, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'summary_title, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC83ba2568dceadf5da2e02e3997d75c6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        total_time, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                        total_time, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA46d4fb273078aad90128d1cc492a358(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        peakmemory, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                        peakmemory, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF1285da3573c31cf9e2f6e9234c8111b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <div>
                <h5>{{#str}}summary_title, koperedashboard_benchmark{{/str}}</h5>
                <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center; margin-top:8px;">
                    <span class="badge text-bg-{{summary.statusclass}}">{{summary.statuslabel}}</span>
                    <span><strong>{{#str}}
                        total_time, koperedashboard_benchmark{{/str}}:</strong> {{{summary.totalseconds}}}</span>
                    <span><strong>{{#str}}
                        peakmemory, koperedashboard_benchmark{{/str}}:</strong> {{{summary.peakmemory}}}
                        MB</span>
                </div>
            </div>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <div>
';
                $buffer .= $indent . '                <h5>';
                $value = $context->find('str');
                $buffer .= $this->sectionA9a3977fb67b156806d023cd88669f6b($context, $indent, $value);
                $buffer .= '</h5>
';
                $buffer .= $indent . '                <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center; margin-top:8px;">
';
                $buffer .= $indent . '                    <span class="badge text-bg-';
                $value = $this->resolveValue($context->findDot('summary.statusclass'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">';
                $value = $this->resolveValue($context->findDot('summary.statuslabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</span>
';
                $buffer .= $indent . '                    <span><strong>';
                $value = $context->find('str');
                $buffer .= $this->sectionC83ba2568dceadf5da2e02e3997d75c6($context, $indent, $value);
                $buffer .= ':</strong> ';
                $value = $this->resolveValue($context->findDot('summary.totalseconds'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '                    <span><strong>';
                $value = $context->find('str');
                $buffer .= $this->sectionA46d4fb273078aad90128d1cc492a358($context, $indent, $value);
                $buffer .= ':</strong> ';
                $value = $this->resolveValue($context->findDot('summary.peakmemory'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '                        MB</span>
';
                $buffer .= $indent . '                </div>
';
                $buffer .= $indent . '            </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section44158cceb664130e37992e09af99d619(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'run_benchmark, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'run_benchmark, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD89c9f0a4c473fabd36f150f295918e0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'results_title, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'results_title, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6306bfcfe0cc6eeabd35d876225c0ff5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'test_name, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'test_name, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB7987ebad4df2d983ae4aecb0e229234(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'iterations, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'iterations, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section766d0be0643e76c860820c37818807b9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'time_elapsed, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'time_elapsed, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE8e1ed2e7706f040e465f9d913eed27e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'result_status, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'result_status, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE85e9a06c20c96be1a4a42ecb034dd4b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'recommendation, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'recommendation, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCf91d17768dc267baf51bba6e3888a7f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td><strong>{{{name}}}</strong></td>
                    <td>{{{iterations}}}</td>
                    <td>{{{seconds}}}</td>
                    <td><span class="badge text-bg-{{{statusclass}}}">{{{statuslabel}}}</span></td>
                    <td>{{{description}}}</td>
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
                $buffer .= $indent . '                    <td><strong>';
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('iterations'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('seconds'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td><span class="badge text-bg-';
                $value = $this->resolveValue($context->find('statusclass'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('statuslabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('description'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section26b15e6339a68103debb937bc5099180(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere_dashboard-card" style="margin-top:16px;">
        <h5>{{#str}}results_title, koperedashboard_benchmark{{/str}}</h5>
        <table class="table table-striped kopere_dashboard-card-table" style="margin-top:12px;">
            <thead>
            <tr>
                <th>{{#str}}test_name, koperedashboard_benchmark{{/str}}</th>
                <th>{{#str}}iterations, koperedashboard_benchmark{{/str}}</th>
                <th>{{#str}}time_elapsed, koperedashboard_benchmark{{/str}}</th>
                <th>{{#str}}result_status, koperedashboard_benchmark{{/str}}</th>
                <th>{{#str}}recommendation, koperedashboard_benchmark{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#results}}
                <tr>
                    <td><strong>{{{name}}}</strong></td>
                    <td>{{{iterations}}}</td>
                    <td>{{{seconds}}}</td>
                    <td><span class="badge text-bg-{{{statusclass}}}">{{{statuslabel}}}</span></td>
                    <td>{{{description}}}</td>
                </tr>
            {{/results}}
            </tbody>
        </table>
    </div>
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere_dashboard-card" style="margin-top:16px;">
';
                $buffer .= $indent . '        <h5>';
                $value = $context->find('str');
                $buffer .= $this->sectionD89c9f0a4c473fabd36f150f295918e0($context, $indent, $value);
                $buffer .= '</h5>
';
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-card-table" style="margin-top:12px;">
';
                $buffer .= $indent . '            <thead>
';
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section6306bfcfe0cc6eeabd35d876225c0ff5($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionB7987ebad4df2d983ae4aecb0e229234($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section766d0be0643e76c860820c37818807b9($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionE8e1ed2e7706f040e465f9d913eed27e($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionE85e9a06c20c96be1a4a42ecb034dd4b($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('results');
                $buffer .= $this->sectionCf91d17768dc267baf51bba6e3888a7f($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF340234d0f3552f20f2310786baa2b84(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'environment_title, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'environment_title, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDbffe054d74c572a121b829e99e7779a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'value, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'value, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1b39df8217d8687d442a95d6ab6b827a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        <div class="{{{messageclass}}}">{{{message}}}</div>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        <div class="';
                $value = $this->resolveValue($context->find('messageclass'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('message'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE16ee6a8254af102992ce4a23fffeacc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{label}}}</td>
                <td>
                    <span class="{{{valueclass}}}">{{{value}}}</span>
                    {{#hasmessage}}
                        <div class="{{{messageclass}}}">{{{message}}}</div>
                    {{/hasmessage}}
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
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>
';
                $buffer .= $indent . '                    <span class="';
                $value = $this->resolveValue($context->find('valueclass'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $value = $context->find('hasmessage');
                $buffer .= $this->section1b39df8217d8687d442a95d6ab6b827a($context, $indent, $value);
                $buffer .= $indent . '                </td>
';
                $buffer .= $indent . '            </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7bd2124d2943dcfc9a1b089d8fab53f3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'recommendations_title, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'recommendations_title, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6acb68988e6d77de8ac9af1d738f0dd8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'help_recommendations, koperedashboard_benchmark';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'help_recommendations, koperedashboard_benchmark';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7eaa4f7cd7abbec6191e7c3c7ff9a5c9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{name}}}</td>
                <td>
                    <span class="{{{valueclass}}}">{{{value}}}</span>
                    {{#hasmessage}}
                        <div class="{{{messageclass}}}">{{{message}}}</div>
                    {{/hasmessage}}
                </td>
                <td><span class="badge text-bg-{{{statusclass}}}">{{{statuslabel}}}</span></td>
                <td>{{{recommendation}}}</td>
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
                $value = $this->resolveValue($context->find('name'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>
';
                $buffer .= $indent . '                    <span class="';
                $value = $this->resolveValue($context->find('valueclass'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span>
';
                $value = $context->find('hasmessage');
                $buffer .= $this->section1b39df8217d8687d442a95d6ab6b827a($context, $indent, $value);
                $buffer .= $indent . '                </td>
';
                $buffer .= $indent . '                <td><span class="badge text-bg-';
                $value = $this->resolveValue($context->find('statusclass'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('statuslabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</span></td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('recommendation'), $context);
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
