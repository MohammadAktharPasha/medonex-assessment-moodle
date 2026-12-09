<?php

class __Mustache_4a9d996717dafdba8a9e9c17a17bc5f5 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="local-kopere-proctoring-userdata">
';
        $buffer .= $indent . '    <div class="card mb-4">
';
        $buffer .= $indent . '        <div class="card-body d-flex align-items-center gap-3">
';
        $buffer .= $indent . '            <div>
';
        $buffer .= $indent . '                ';
        $value = $this->resolveValue($context->find('userpicture'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '            <div>
';
        $buffer .= $indent . '                <h3 class="mb-1">';
        $value = $this->resolveValue($context->find('title'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</h3>
';
        $buffer .= $indent . '                <div class="text-muted">';
        $value = $this->resolveValue($context->find('userfullname'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="row mb-4">
';
        $buffer .= $indent . '        <div class="col-md-4 mb-3">
';
        $buffer .= $indent . '            <div class="card h-100">
';
        $buffer .= $indent . '                <div class="card-body">
';
        $buffer .= $indent . '                    <div class="small text-muted">';
        $value = $context->find('str');
        $buffer .= $this->sectionE2b12b617af919d70c023535364be7e6($context, $indent, $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '                    <div class="h2 mb-0">';
        $value = $this->resolveValue($context->find('summary_attempts'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="col-md-4 mb-3">
';
        $buffer .= $indent . '            <div class="card h-100">
';
        $buffer .= $indent . '                <div class="card-body">
';
        $buffer .= $indent . '                    <div class="small text-muted">
';
        $buffer .= $indent . '                        ';
        $value = $context->find('str');
        $buffer .= $this->section40ded539835f51625835d1dcb44acb5b($context, $indent, $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '                    <div class="h2 mb-0">';
        $value = $this->resolveValue($context->find('summary_contracts'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="col-md-4 mb-3">
';
        $buffer .= $indent . '            <div class="card h-100">
';
        $buffer .= $indent . '                <div class="card-body">
';
        $buffer .= $indent . '                    <div class="small text-muted">';
        $value = $context->find('str');
        $buffer .= $this->section2f8d4c9be6d0373edb23b26c1a196546($context, $indent, $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '                    <div class="h2 mb-0">';
        $value = $this->resolveValue($context->find('summary_logs'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $value = $context->find('hasattempts');
        $buffer .= $this->sectionFcbdac4dcd0b9329f8edbb2046ad46d6($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hasattempts');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-info">
';
            $buffer .= $indent . '            ';
            $value = $context->find('str');
            $buffer .= $this->sectionFc13770c888be7934150a9fddb024f05($context, $indent, $value);
            $buffer .= '
';
            $buffer .= $indent . '        </div>
';
        }
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionE2b12b617af919d70c023535364be7e6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_total_attempts, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_total_attempts, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section40ded539835f51625835d1dcb44acb5b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_total_contracts, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_total_contracts, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2f8d4c9be6d0373edb23b26c1a196546(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_logs, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_logs, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section95fb8eef9acaff642cf67982848527b8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_attempt_label, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_attempt_label, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section91f350d8f77e772344e6604468642818(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_attempt_details, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_attempt_details, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section330fa8334daa85ae9ca1004152bd90e5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_attemptid, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_attemptid, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section62b08129112cd27063884780d6fc2923(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_activity, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_activity, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section60d5c04a41e58d2b09437477740dc4ca(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_focuscount, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_focuscount, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8b46278d020d3ce6ad3aa308e2832d66(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_fullscreencount, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_fullscreencount, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD190fd2606dcffcca7d5871b27b239e7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_blocked, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_blocked, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3222c7d16f8d6fca404bb04f74987630(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_blockedreason, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_blockedreason, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section33bda62fcdd72860445af5f6b1cf57c4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_created, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_created, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9bef7e0740b4b51f86f46e47de043588(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_started, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_started, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section76e4d25c09f19e6ef6a79ab168689195(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_finished, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_finished, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section67e48ca49e93721ae34d06495c8566f1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_contract_details, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_contract_details, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2cba95bf8a55d3446a103d064f4253ef(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_contractaccepted, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_contractaccepted, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section05b75094bc556140589af0e8e99bf551(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_contracttime, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_contracttime, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section39afd8cdf961b1f74ec755519231a525(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_ip, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_ip, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section178eccdec427ad628105f7385d75c3e8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_useragent, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_useragent, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9f55852712dc8247c6c94bf31b165e7b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_screenresolution, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_screenresolution, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0b87b561837b2e46df5ff42897f4b6d7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_geo, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_geo, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section10ad7fd04a571e79ae6017770fc704ec(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_log_action, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_log_action, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section721b4f6c26a66669d825bac32ed753ff(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_time, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_time, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1ef8eab3a00ac58fc25dd44038cc0c5c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                        <tr>
                                            <td>{{{actionvalue}}}</td>
                                            <td>{{{time}}}</td>
                                            <td>{{{ip}}}</td>
                                            <td>{{{screenresolution}}}</td>
                                            <td><small>{{{useragent}}}</small></td>
                                        </tr>
                                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                        <tr>
';
                $buffer .= $indent . '                                            <td>';
                $value = $this->resolveValue($context->find('actionvalue'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                            <td>';
                $value = $this->resolveValue($context->find('time'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                            <td>';
                $value = $this->resolveValue($context->find('ip'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                            <td>';
                $value = $this->resolveValue($context->find('screenresolution'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                            <td><small>';
                $value = $this->resolveValue($context->find('useragent'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</small></td>
';
                $buffer .= $indent . '                                        </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3d3861859297fc5ca360d0e92e7af85f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <div class="table-responsive">
                                <table class="table table-striped table-sm">
                                    <thead>
                                    <tr>
                                        <th>{{#str}}userdata_log_action, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_time, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_ip, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_screenresolution, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_useragent, local_kopere_proctoring{{/str}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    {{#logs}}
                                        <tr>
                                            <td>{{{actionvalue}}}</td>
                                            <td>{{{time}}}</td>
                                            <td>{{{ip}}}</td>
                                            <td>{{{screenresolution}}}</td>
                                            <td><small>{{{useragent}}}</small></td>
                                        </tr>
                                    {{/logs}}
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
                
                $buffer .= $indent . '                            <div class="table-responsive">
';
                $buffer .= $indent . '                                <table class="table table-striped table-sm">
';
                $buffer .= $indent . '                                    <thead>
';
                $buffer .= $indent . '                                    <tr>
';
                $buffer .= $indent . '                                        <th>';
                $value = $context->find('str');
                $buffer .= $this->section10ad7fd04a571e79ae6017770fc704ec($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                        <th>';
                $value = $context->find('str');
                $buffer .= $this->section721b4f6c26a66669d825bac32ed753ff($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                        <th>';
                $value = $context->find('str');
                $buffer .= $this->section39afd8cdf961b1f74ec755519231a525($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                        <th>';
                $value = $context->find('str');
                $buffer .= $this->section9f55852712dc8247c6c94bf31b165e7b($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                        <th>';
                $value = $context->find('str');
                $buffer .= $this->section178eccdec427ad628105f7385d75c3e8($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    </tr>
';
                $buffer .= $indent . '                                    </thead>
';
                $buffer .= $indent . '                                    <tbody>
';
                $value = $context->find('logs');
                $buffer .= $this->section1ef8eab3a00ac58fc25dd44038cc0c5c($context, $indent, $value);
                $buffer .= $indent . '                                    </tbody>
';
                $buffer .= $indent . '                                </table>
';
                $buffer .= $indent . '                            </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section384b879c39789d5fac952e6b5c81a171(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_nologs, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_nologs, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section27eb5c83b33e98df54193d821ec63ba5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <div class="card mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <strong>{{{coursename}}}</strong><br>
                        <a href="{{{quizurl}}}">{{{quizname}}}</a>
                    </div>
                    <div class="text-muted text-end">
                        {{#str}}userdata_attempt_label, local_kopere_proctoring{{/str}} #{{{attemptnumber}}}<br>
                        {{{attemptstate}}}
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <h5>{{#str}}userdata_attempt_details, local_kopere_proctoring{{/str}}</h5>
                            <table class="table table-sm">
                                <tbody>
                                <tr>
                                    <th>{{#str}}userdata_attemptid, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{attemptid}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_activity, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{cmid}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_focuscount, local_kopere_proctoring{{/str}}</th>
                                    <td>{{focuscount}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_fullscreencount, local_kopere_proctoring{{/str}}</th>
                                    <td>{{fullscreencount}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_blocked, local_kopere_proctoring{{/str}}</th>
                                    <td>{{blockedlabel}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_blockedreason, local_kopere_proctoring{{/str}}</th>
                                    <td>{{blockedreason}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_created, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{createdtime}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_started, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{timestart}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_finished, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{timefinish}}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <h5>{{#str}}userdata_contract_details, local_kopere_proctoring{{/str}}</h5>
                            <table class="table table-sm">
                                <tbody>
                                <tr>
                                    <th>{{#str}}userdata_contractaccepted, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{contractacceptedlabel}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_contracttime, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{contracttime}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_ip, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{contractip}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_useragent, local_kopere_proctoring{{/str}}</th>
                                    <td><small>{{{contractuseragent}}}</small></td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_screenresolution, local_kopere_proctoring{{/str}}</th>
                                    <td>{{contractscreenresolution}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_geo, local_kopere_proctoring{{/str}}</th>
                                    <td>{{contractgeo}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div>
                        <h5>{{#str}}userdata_logs, local_kopere_proctoring{{/str}} ({{{logcount}}})</h5>

                        {{#haslogs}}
                            <div class="table-responsive">
                                <table class="table table-striped table-sm">
                                    <thead>
                                    <tr>
                                        <th>{{#str}}userdata_log_action, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_time, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_ip, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_screenresolution, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_useragent, local_kopere_proctoring{{/str}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    {{#logs}}
                                        <tr>
                                            <td>{{{actionvalue}}}</td>
                                            <td>{{{time}}}</td>
                                            <td>{{{ip}}}</td>
                                            <td>{{{screenresolution}}}</td>
                                            <td><small>{{{useragent}}}</small></td>
                                        </tr>
                                    {{/logs}}
                                    </tbody>
                                </table>
                            </div>
                        {{/haslogs}}

                        {{^haslogs}}
                            <div class="alert alert-secondary mb-0">
                                {{#str}}userdata_nologs, local_kopere_proctoring{{/str}}
                            </div>
                        {{/haslogs}}
                    </div>
                </div>
            </div>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <div class="card mb-4">
';
                $buffer .= $indent . '                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
';
                $buffer .= $indent . '                    <div>
';
                $buffer .= $indent . '                        <strong>';
                $value = $this->resolveValue($context->find('coursename'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</strong><br>
';
                $buffer .= $indent . '                        <a href="';
                $value = $this->resolveValue($context->find('quizurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">';
                $value = $this->resolveValue($context->find('quizname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a>
';
                $buffer .= $indent . '                    </div>
';
                $buffer .= $indent . '                    <div class="text-muted text-end">
';
                $buffer .= $indent . '                        ';
                $value = $context->find('str');
                $buffer .= $this->section95fb8eef9acaff642cf67982848527b8($context, $indent, $value);
                $buffer .= ' #';
                $value = $this->resolveValue($context->find('attemptnumber'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '<br>
';
                $buffer .= $indent . '                        ';
                $value = $this->resolveValue($context->find('attemptstate'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '                    </div>
';
                $buffer .= $indent . '                </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                <div class="card-body">
';
                $buffer .= $indent . '                    <div class="row">
';
                $buffer .= $indent . '                        <div class="col-lg-6 mb-3">
';
                $buffer .= $indent . '                            <h5>';
                $value = $context->find('str');
                $buffer .= $this->section91f350d8f77e772344e6604468642818($context, $indent, $value);
                $buffer .= '</h5>
';
                $buffer .= $indent . '                            <table class="table table-sm">
';
                $buffer .= $indent . '                                <tbody>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section330fa8334daa85ae9ca1004152bd90e5($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('attemptid'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section62b08129112cd27063884780d6fc2923($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('cmid'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section60d5c04a41e58d2b09437477740dc4ca($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('focuscount'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section8b46278d020d3ce6ad3aa308e2832d66($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('fullscreencount'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionD190fd2606dcffcca7d5871b27b239e7($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('blockedlabel'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section3222c7d16f8d6fca404bb04f74987630($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('blockedreason'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section33bda62fcdd72860445af5f6b1cf57c4($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('createdtime'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section9bef7e0740b4b51f86f46e47de043588($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('timestart'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section76e4d25c09f19e6ef6a79ab168689195($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('timefinish'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                </tbody>
';
                $buffer .= $indent . '                            </table>
';
                $buffer .= $indent . '                        </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                        <div class="col-lg-6 mb-3">
';
                $buffer .= $indent . '                            <h5>';
                $value = $context->find('str');
                $buffer .= $this->section67e48ca49e93721ae34d06495c8566f1($context, $indent, $value);
                $buffer .= '</h5>
';
                $buffer .= $indent . '                            <table class="table table-sm">
';
                $buffer .= $indent . '                                <tbody>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section2cba95bf8a55d3446a103d064f4253ef($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('contractacceptedlabel'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section05b75094bc556140589af0e8e99bf551($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('contracttime'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section39afd8cdf961b1f74ec755519231a525($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('contractip'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section178eccdec427ad628105f7385d75c3e8($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td><small>';
                $value = $this->resolveValue($context->find('contractuseragent'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</small></td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section9f55852712dc8247c6c94bf31b165e7b($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('contractscreenresolution'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                <tr>
';
                $buffer .= $indent . '                                    <th>';
                $value = $context->find('str');
                $buffer .= $this->section0b87b561837b2e46df5ff42897f4b6d7($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                                    <td>';
                $value = $this->resolveValue($context->find('contractgeo'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '</td>
';
                $buffer .= $indent . '                                </tr>
';
                $buffer .= $indent . '                                </tbody>
';
                $buffer .= $indent . '                            </table>
';
                $buffer .= $indent . '                        </div>
';
                $buffer .= $indent . '                    </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                    <div>
';
                $buffer .= $indent . '                        <h5>';
                $value = $context->find('str');
                $buffer .= $this->section2f8d4c9be6d0373edb23b26c1a196546($context, $indent, $value);
                $buffer .= ' (';
                $value = $this->resolveValue($context->find('logcount'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= ')</h5>
';
                $buffer .= $indent . '
';
                $value = $context->find('haslogs');
                $buffer .= $this->section3d3861859297fc5ca360d0e92e7af85f($context, $indent, $value);
                $buffer .= $indent . '
';
                $value = $context->find('haslogs');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                            <div class="alert alert-secondary mb-0">
';
                    $buffer .= $indent . '                                ';
                    $value = $context->find('str');
                    $buffer .= $this->section384b879c39789d5fac952e6b5c81a171($context, $indent, $value);
                    $buffer .= '
';
                    $buffer .= $indent . '                            </div>
';
                }
                $buffer .= $indent . '                    </div>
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

    private function sectionFcbdac4dcd0b9329f8edbb2046ad46d6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        {{#attempts}}
            <div class="card mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <strong>{{{coursename}}}</strong><br>
                        <a href="{{{quizurl}}}">{{{quizname}}}</a>
                    </div>
                    <div class="text-muted text-end">
                        {{#str}}userdata_attempt_label, local_kopere_proctoring{{/str}} #{{{attemptnumber}}}<br>
                        {{{attemptstate}}}
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <h5>{{#str}}userdata_attempt_details, local_kopere_proctoring{{/str}}</h5>
                            <table class="table table-sm">
                                <tbody>
                                <tr>
                                    <th>{{#str}}userdata_attemptid, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{attemptid}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_activity, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{cmid}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_focuscount, local_kopere_proctoring{{/str}}</th>
                                    <td>{{focuscount}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_fullscreencount, local_kopere_proctoring{{/str}}</th>
                                    <td>{{fullscreencount}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_blocked, local_kopere_proctoring{{/str}}</th>
                                    <td>{{blockedlabel}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_blockedreason, local_kopere_proctoring{{/str}}</th>
                                    <td>{{blockedreason}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_created, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{createdtime}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_started, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{timestart}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_finished, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{timefinish}}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <h5>{{#str}}userdata_contract_details, local_kopere_proctoring{{/str}}</h5>
                            <table class="table table-sm">
                                <tbody>
                                <tr>
                                    <th>{{#str}}userdata_contractaccepted, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{contractacceptedlabel}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_contracttime, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{contracttime}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_ip, local_kopere_proctoring{{/str}}</th>
                                    <td>{{{contractip}}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_useragent, local_kopere_proctoring{{/str}}</th>
                                    <td><small>{{{contractuseragent}}}</small></td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_screenresolution, local_kopere_proctoring{{/str}}</th>
                                    <td>{{contractscreenresolution}}</td>
                                </tr>
                                <tr>
                                    <th>{{#str}}userdata_geo, local_kopere_proctoring{{/str}}</th>
                                    <td>{{contractgeo}}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div>
                        <h5>{{#str}}userdata_logs, local_kopere_proctoring{{/str}} ({{{logcount}}})</h5>

                        {{#haslogs}}
                            <div class="table-responsive">
                                <table class="table table-striped table-sm">
                                    <thead>
                                    <tr>
                                        <th>{{#str}}userdata_log_action, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_time, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_ip, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_screenresolution, local_kopere_proctoring{{/str}}</th>
                                        <th>{{#str}}userdata_useragent, local_kopere_proctoring{{/str}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    {{#logs}}
                                        <tr>
                                            <td>{{{actionvalue}}}</td>
                                            <td>{{{time}}}</td>
                                            <td>{{{ip}}}</td>
                                            <td>{{{screenresolution}}}</td>
                                            <td><small>{{{useragent}}}</small></td>
                                        </tr>
                                    {{/logs}}
                                    </tbody>
                                </table>
                            </div>
                        {{/haslogs}}

                        {{^haslogs}}
                            <div class="alert alert-secondary mb-0">
                                {{#str}}userdata_nologs, local_kopere_proctoring{{/str}}
                            </div>
                        {{/haslogs}}
                    </div>
                </div>
            </div>
        {{/attempts}}
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('attempts');
                $buffer .= $this->section27eb5c83b33e98df54193d821ec63ba5($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionFc13770c888be7934150a9fddb024f05(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'userdata_noattempts, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'userdata_noattempts, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
