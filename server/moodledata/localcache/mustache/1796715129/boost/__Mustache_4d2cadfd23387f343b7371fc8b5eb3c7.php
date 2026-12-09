<?php

class __Mustache_4d2cadfd23387f343b7371fc8b5eb3c7 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="row">
';
        $buffer .= $indent . '        <div class="col-12 col-md-6">
';
        $buffer .= $indent . '            <div class="kopere_dashboard-card h-100">
';
        $buffer .= $indent . '                <h4>';
        $value = $context->find('str');
        $buffer .= $this->sectionCd54c139ade77b6c9ca888f91f7c25aa($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '                <p class="text-muted">';
        $value = $context->find('str');
        $buffer .= $this->section55a97daccf42a99e0de2b586939861a1($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '                <div class="alert alert-light" style="margin-bottom: 16px;">
';
        $buffer .= $indent . '                    <strong>';
        $value = $context->find('str');
        $buffer .= $this->section9f3e816015e874c50a5092293584efdf($context, $indent, $value);
        $buffer .= '</strong>
';
        $buffer .= $indent . '                    ';
        $value = $this->resolveValue($context->find('sourcedblabel'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '
';
        $value = $context->find('cangenerate');
        $buffer .= $this->sectionBca68469ba38f0c7f2021b035f6fc950($context, $indent, $value);
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="col-12 col-md-3">
';
        $buffer .= $indent . '            <div class="kopere_dashboard-card h-100">
';
        $buffer .= $indent . '                <h4>';
        $value = $context->find('str');
        $buffer .= $this->sectionD49bc77d9769d06b62900a2e76d3fa37($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '                <p class="text-muted">';
        $value = $context->find('str');
        $buffer .= $this->section4702d6e4b8f6dc51aacd9ee89b24f5a5($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '
';
        $value = $context->find('cangenerate');
        $buffer .= $this->section1f19ccfea9f9618634b1cd4611532a45($context, $indent, $value);
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="col-12 col-md-3">
';
        $buffer .= $indent . '            <div class="kopere_dashboard-card h-100">
';
        $buffer .= $indent . '                <h4>';
        $value = $context->find('str');
        $buffer .= $this->sectionC9d163478610066b1baa161ff141c16b($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '                <p class="text-muted">';
        $value = $context->find('str');
        $buffer .= $this->section608ea48e77a3ceb8edea8e5e44a54fdc($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '
';
        $value = $context->find('is_alternative_file_system');
        if (empty($value)) {
            
            $buffer .= $indent . '                    <div class="alert alert-warning">
';
            $buffer .= $indent . '                        <h4>';
            $value = $context->find('str');
            $buffer .= $this->sectionC057283980cf8862ef0624efc2ec1680($context, $indent, $value);
            $buffer .= '</h4>
';
            $buffer .= $indent . '                        <p>';
            $value = $context->find('str');
            $buffer .= $this->sectionE38e94b35909e5b32d909fd7552e5de6($context, $indent, $value);
            $buffer .= '</p>
';
            $buffer .= $indent . '                    </div>
';
        }
        $buffer .= $indent . '
';
        $value = $context->find('is_alternative_file_system');
        $buffer .= $this->section73dfece2bd56a791c06f30f2dc70b4bc($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('is_alternative_file_system');
        $buffer .= $this->section546e3bd46890267b1547a94201df8c27($context, $indent, $value);
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card" style="margin-top: 16px;">
';
        $buffer .= $indent . '    <h4 style="margin-bottom: 16px;">';
        $value = $context->find('str');
        $buffer .= $this->section22987ecbca525c44c51bc2a1aedadd48($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '
';
        $value = $context->find('hasfiles');
        $buffer .= $this->section242c92c9555eb3c3ed8efd20a22e160c($context, $indent, $value);
        $buffer .= $indent . '
';
        $value = $context->find('hasfiles');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="alert alert-light" style="margin-bottom: 0;">';
            $value = $context->find('str');
            $buffer .= $this->section9ca7098d4ff70c3c5a696f4d03711721($context, $indent, $value);
            $buffer .= '</div>
';
        }
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionCd54c139ade77b6c9ca888f91f7c25aa(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'database_title, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'database_title, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section55a97daccf42a99e0de2b586939861a1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'database_desc, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'database_desc, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9f3e816015e874c50a5092293584efdf(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'current_source_label, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'current_source_label, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD9886b936aeae3ee35fc0d41b1a2d3bb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'outputformat_label, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'outputformat_label, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9e2875c627d2dbad7c957250bbb623f7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'selected';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'selected';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF3c6713e015b43feb6dffe9fc7e4ce1a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                    <option value="';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" ';
                $value = $context->find('selected');
                $buffer .= $this->section9e2875c627d2dbad7c957250bbb623f7($context, $indent, $value);
                $buffer .= '>';
                $value = $this->resolveValue($context->find('label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</option>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC9c8036760dcff468759304ef31280d7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                outputformat_desc, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                                outputformat_desc, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section51d7c9c652ced0161cb587bacd669266(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'checked';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'checked';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF86adf5ba1dcc3f6121b38566d8250d4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'separatelogs_label, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'separatelogs_label, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD6caa34807d5c578af68afa6939c8cbe(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                separatelogs_desc, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '                                separatelogs_desc, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC83b2f43b916fe68c9ffa2f5b5a70fd5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_generate_database, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_generate_database, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBca68469ba38f0c7f2021b035f6fc950(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <form method="post" action="">
                        <input type="hidden" name="sesskey" value="{{{sesskey}}}">
                        <input type="hidden" name="action" value="database">

                        <div class="form-group">
                            <label for="id_dbformat">{{#str}}outputformat_label, koperedashboard_backup{{/str}}</label>
                            <select id="id_dbformat" name="dbformat" class="custom-select form-control">
                                {{#formats}}
                                    <option value="{{{value}}}" {{#selected}}selected{{/selected}}>{{{label}}}</option>
                                {{/formats}}
                            </select>
                            <small class="form-text text-muted">{{#str}}
                                outputformat_desc, koperedashboard_backup{{/str}}</small>
                        </div>

                        <div class="form-group form-check" style="margin-top: 12px;">
                            <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="id_separatelogs"
                                    name="separatelogs"
                                    value="1"
                                    {{#separatelogs}}checked{{/separatelogs}}>
                            <label class="form-check-label" for="id_separatelogs">
                                {{#str}}separatelogs_label, koperedashboard_backup{{/str}}
                            </label>
                            <small class="form-text text-muted">{{#str}}
                                separatelogs_desc, koperedashboard_backup{{/str}}</small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            {{#str}}action_generate_database, koperedashboard_backup{{/str}}
                        </button>
                    </form>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <form method="post" action="">
';
                $buffer .= $indent . '                        <input type="hidden" name="sesskey" value="';
                $value = $this->resolveValue($context->find('sesskey'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        <input type="hidden" name="action" value="database">
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                        <div class="form-group">
';
                $buffer .= $indent . '                            <label for="id_dbformat">';
                $value = $context->find('str');
                $buffer .= $this->sectionD9886b936aeae3ee35fc0d41b1a2d3bb($context, $indent, $value);
                $buffer .= '</label>
';
                $buffer .= $indent . '                            <select id="id_dbformat" name="dbformat" class="custom-select form-control">
';
                $value = $context->find('formats');
                $buffer .= $this->sectionF3c6713e015b43feb6dffe9fc7e4ce1a($context, $indent, $value);
                $buffer .= $indent . '                            </select>
';
                $buffer .= $indent . '                            <small class="form-text text-muted">';
                $value = $context->find('str');
                $buffer .= $this->sectionC9c8036760dcff468759304ef31280d7($context, $indent, $value);
                $buffer .= '</small>
';
                $buffer .= $indent . '                        </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                        <div class="form-group form-check" style="margin-top: 12px;">
';
                $buffer .= $indent . '                            <input
';
                $buffer .= $indent . '                                    type="checkbox"
';
                $buffer .= $indent . '                                    class="form-check-input"
';
                $buffer .= $indent . '                                    id="id_separatelogs"
';
                $buffer .= $indent . '                                    name="separatelogs"
';
                $buffer .= $indent . '                                    value="1"
';
                $buffer .= $indent . '                                    ';
                $value = $context->find('separatelogs');
                $buffer .= $this->section51d7c9c652ced0161cb587bacd669266($context, $indent, $value);
                $buffer .= '>
';
                $buffer .= $indent . '                            <label class="form-check-label" for="id_separatelogs">
';
                $buffer .= $indent . '                                ';
                $value = $context->find('str');
                $buffer .= $this->sectionF86adf5ba1dcc3f6121b38566d8250d4($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            </label>
';
                $buffer .= $indent . '                            <small class="form-text text-muted">';
                $value = $context->find('str');
                $buffer .= $this->sectionD6caa34807d5c578af68afa6939c8cbe($context, $indent, $value);
                $buffer .= '</small>
';
                $buffer .= $indent . '                        </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                        <button type="submit" class="btn btn-primary">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->sectionC83b2f43b916fe68c9ffa2f5b5a70fd5($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </button>
';
                $buffer .= $indent . '                    </form>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD49bc77d9769d06b62900a2e76d3fa37(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'moodledata_title, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'moodledata_title, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section4702d6e4b8f6dc51aacd9ee89b24f5a5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'moodledata_desc, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'moodledata_desc, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD8467c21654df832d4b45f62b662b807(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_generate_moodledata, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_generate_moodledata, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1f19ccfea9f9618634b1cd4611532a45(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    <form method="post" action="">
                        <input type="hidden" name="sesskey" value="{{{sesskey}}}">
                        <input type="hidden" name="action" value="moodledata">
                        <button type="submit" class="btn btn-primary">
                            {{#str}}action_generate_moodledata, koperedashboard_backup{{/str}}
                        </button>
                    </form>
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    <form method="post" action="">
';
                $buffer .= $indent . '                        <input type="hidden" name="sesskey" value="';
                $value = $this->resolveValue($context->find('sesskey'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                        <input type="hidden" name="action" value="moodledata">
';
                $buffer .= $indent . '                        <button type="submit" class="btn btn-primary">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->sectionD8467c21654df832d4b45f62b662b807($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </button>
';
                $buffer .= $indent . '                    </form>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC9d163478610066b1baa161ff141c16b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'friendly_installation_title, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'friendly_installation_title, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section608ea48e77a3ceb8edea8e5e44a54fdc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'friendly_installation_desc, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'friendly_installation_desc, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC057283980cf8862ef0624efc2ec1680(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'friendly_installation_alternative_not_title, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'friendly_installation_alternative_not_title, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE38e94b35909e5b32d909fd7552e5de6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'friendly_installation_alternative_not_desc, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'friendly_installation_alternative_not_desc, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD3072d52f9bcd834226d436797753f7a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'friendly_installation_alternative_ok_title, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'friendly_installation_alternative_ok_title, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE6f270f9785d324bfdbcc1ff33f39f50(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'friendly_installation_alternative_ok_desc, koperedashboard_backup,
                                {{alternative_file_system_settings}} ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'friendly_installation_alternative_ok_desc, koperedashboard_backup,
';
                $buffer .= $indent . '                                ';
                $value = $this->resolveValue($context->find('alternative_file_system_settings'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section73dfece2bd56a791c06f30f2dc70b4bc(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    {{^is_alternative_missing}}
                        <div class="alert alert-warning">
                            <h4>{{#str}}friendly_installation_alternative_ok_title, koperedashboard_backup{{/str}}</h4>
                            <p>{{#str}}friendly_installation_alternative_ok_desc, koperedashboard_backup,
                                {{alternative_file_system_settings}} {{/str}}</p>
                        </div>
                    {{/is_alternative_missing}}
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('is_alternative_missing');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                        <div class="alert alert-warning">
';
                    $buffer .= $indent . '                            <h4>';
                    $value = $context->find('str');
                    $buffer .= $this->sectionD3072d52f9bcd834226d436797753f7a($context, $indent, $value);
                    $buffer .= '</h4>
';
                    $buffer .= $indent . '                            <p>';
                    $value = $context->find('str');
                    $buffer .= $this->sectionE6f270f9785d324bfdbcc1ff33f39f50($context, $indent, $value);
                    $buffer .= '</p>
';
                    $buffer .= $indent . '                        </div>
';
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section526d5709abf3447cbeb099be72d805f7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                            <a href="{{{alternative_storageurl}}}"
                                               target="_blank">{{{alternative_storagename}}}</a>
                                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                            <a href="';
                $value = $this->resolveValue($context->find('alternative_storageurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                               target="_blank">';
                $value = $this->resolveValue($context->find('alternative_storagename'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section39143b01937cc41a2bdc6cc7445471e0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                    <p>
                                        <strong>Storage</strong>:
                                        {{#alternative_storageurl}}
                                            <a href="{{{alternative_storageurl}}}"
                                               target="_blank">{{{alternative_storagename}}}</a>
                                        {{/alternative_storageurl}}
                                        {{^alternative_storageurl}}
                                            {{{alternative_storagename}}}
                                        {{/alternative_storageurl}}
                                    </p>
                                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                    <p>
';
                $buffer .= $indent . '                                        <strong>Storage</strong>:
';
                $value = $context->find('alternative_storageurl');
                $buffer .= $this->section526d5709abf3447cbeb099be72d805f7($context, $indent, $value);
                $value = $context->find('alternative_storageurl');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                                            ';
                    $value = $this->resolveValue($context->find('alternative_storagename'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '
';
                }
                $buffer .= $indent . '                                    </p>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB471be5b3c3da9b8dadcf3fb4cb48f7e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'friendly_installation_generate, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'friendly_installation_generate, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC66267ad3a423fb8aa666952206f96a6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <form method="post">
                                {{#alternative_storagename}}
                                    <p>
                                        <strong>Storage</strong>:
                                        {{#alternative_storageurl}}
                                            <a href="{{{alternative_storageurl}}}"
                                               target="_blank">{{{alternative_storagename}}}</a>
                                        {{/alternative_storageurl}}
                                        {{^alternative_storageurl}}
                                            {{{alternative_storagename}}}
                                        {{/alternative_storageurl}}
                                    </p>
                                {{/alternative_storagename}}

                                <input type="hidden" name="sesskey" value="{{{sesskey}}}">
                                <input type="hidden" name="action" value="friendly_installation">
                                <button type="submit" class="btn btn-primary">
                                    {{#str}}friendly_installation_generate, koperedashboard_backup{{/str}}
                                </button>
                            </form>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <form method="post">
';
                $value = $context->find('alternative_storagename');
                $buffer .= $this->section39143b01937cc41a2bdc6cc7445471e0($context, $indent, $value);
                $buffer .= $indent . '
';
                $buffer .= $indent . '                                <input type="hidden" name="sesskey" value="';
                $value = $this->resolveValue($context->find('sesskey'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                                <input type="hidden" name="action" value="friendly_installation">
';
                $buffer .= $indent . '                                <button type="submit" class="btn btn-primary">
';
                $buffer .= $indent . '                                    ';
                $value = $context->find('str');
                $buffer .= $this->sectionB471be5b3c3da9b8dadcf3fb4cb48f7e($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                                </button>
';
                $buffer .= $indent . '                            </form>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5088b5433bf0c6fee0da2959811e20f2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        {{#cangenerate}}
                            <form method="post">
                                {{#alternative_storagename}}
                                    <p>
                                        <strong>Storage</strong>:
                                        {{#alternative_storageurl}}
                                            <a href="{{{alternative_storageurl}}}"
                                               target="_blank">{{{alternative_storagename}}}</a>
                                        {{/alternative_storageurl}}
                                        {{^alternative_storageurl}}
                                            {{{alternative_storagename}}}
                                        {{/alternative_storageurl}}
                                    </p>
                                {{/alternative_storagename}}

                                <input type="hidden" name="sesskey" value="{{{sesskey}}}">
                                <input type="hidden" name="action" value="friendly_installation">
                                <button type="submit" class="btn btn-primary">
                                    {{#str}}friendly_installation_generate, koperedashboard_backup{{/str}}
                                </button>
                            </form>
                        {{/cangenerate}}
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('cangenerate');
                $buffer .= $this->sectionC66267ad3a423fb8aa666952206f96a6($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section546e3bd46890267b1547a94201df8c27(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    {{#is_alternative_missing}}
                        {{#cangenerate}}
                            <form method="post">
                                {{#alternative_storagename}}
                                    <p>
                                        <strong>Storage</strong>:
                                        {{#alternative_storageurl}}
                                            <a href="{{{alternative_storageurl}}}"
                                               target="_blank">{{{alternative_storagename}}}</a>
                                        {{/alternative_storageurl}}
                                        {{^alternative_storageurl}}
                                            {{{alternative_storagename}}}
                                        {{/alternative_storageurl}}
                                    </p>
                                {{/alternative_storagename}}

                                <input type="hidden" name="sesskey" value="{{{sesskey}}}">
                                <input type="hidden" name="action" value="friendly_installation">
                                <button type="submit" class="btn btn-primary">
                                    {{#str}}friendly_installation_generate, koperedashboard_backup{{/str}}
                                </button>
                            </form>
                        {{/cangenerate}}
                    {{/is_alternative_missing}}
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('is_alternative_missing');
                $buffer .= $this->section5088b5433bf0c6fee0da2959811e20f2($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section22987ecbca525c44c51bc2a1aedadd48(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'history_title, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'history_title, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section61e4bd0ac08425a1a169f090f6a49d23(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_type, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_type, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3be9485747a5664cec792f70455a6f44(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_file, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_file, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7104b9738f0a70853645cb961445b2a5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_size, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_size, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB91f999899ebcc559e885e3a35b4b7d5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_created, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_created, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA13262d8eaf8b6dffde6b9f4a3d635dd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col_actions, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col_actions, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5df1905c5a37593163d39b2b7cd71d64(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_download, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_download, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6b63a7d3af6cc67d29b62769651cbeec(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'action_delete, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'action_delete, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9d06a9c7fe391acb1dbbedae0eeff8a0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                <tr>
                    <td>{{{type_label}}}</td>
                    <td><code>{{{filename}}}</code></td>
                    <td>{{{size}}}</td>
                    <td>{{{timecreated}}}</td>
                    <td style="white-space:nowrap;">
                        <a class="btn btn-secondary btn-sm" href="{{{downloadurl}}}">
                            {{#str}}action_download, koperedashboard_backup{{/str}}
                        </a>
                        <a class="btn btn-danger btn-sm" href="{{{deleteurl}}}">
                            {{#str}}action_delete, koperedashboard_backup{{/str}}
                        </a>
                    </td>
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
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('type_label'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td><code>';
                $value = $this->resolveValue($context->find('filename'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</code></td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('size'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td>';
                $value = $this->resolveValue($context->find('timecreated'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                    <td style="white-space:nowrap;">
';
                $buffer .= $indent . '                        <a class="btn btn-secondary btn-sm" href="';
                $value = $this->resolveValue($context->find('downloadurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->section5df1905c5a37593163d39b2b7cd71d64($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </a>
';
                $buffer .= $indent . '                        <a class="btn btn-danger btn-sm" href="';
                $value = $this->resolveValue($context->find('deleteurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->section6b63a7d3af6cc67d29b62769651cbeec($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </a>
';
                $buffer .= $indent . '                    </td>
';
                $buffer .= $indent . '                </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section242c92c9555eb3c3ed8efd20a22e160c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <table class="table table-striped kopere_dashboard-card-table">
            <thead>
            <tr>
                <th>{{#str}}col_type, koperedashboard_backup{{/str}}</th>
                <th>{{#str}}col_file, koperedashboard_backup{{/str}}</th>
                <th>{{#str}}col_size, koperedashboard_backup{{/str}}</th>
                <th>{{#str}}col_created, koperedashboard_backup{{/str}}</th>
                <th>{{#str}}col_actions, koperedashboard_backup{{/str}}</th>
            </tr>
            </thead>
            <tbody>
            {{#files}}
                <tr>
                    <td>{{{type_label}}}</td>
                    <td><code>{{{filename}}}</code></td>
                    <td>{{{size}}}</td>
                    <td>{{{timecreated}}}</td>
                    <td style="white-space:nowrap;">
                        <a class="btn btn-secondary btn-sm" href="{{{downloadurl}}}">
                            {{#str}}action_download, koperedashboard_backup{{/str}}
                        </a>
                        <a class="btn btn-danger btn-sm" href="{{{deleteurl}}}">
                            {{#str}}action_delete, koperedashboard_backup{{/str}}
                        </a>
                    </td>
                </tr>
            {{/files}}
            </tbody>
        </table>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <table class="table table-striped kopere_dashboard-card-table">
';
                $buffer .= $indent . '            <thead>
';
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section61e4bd0ac08425a1a169f090f6a49d23($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section3be9485747a5664cec792f70455a6f44($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->section7104b9738f0a70853645cb961445b2a5($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionB91f999899ebcc559e885e3a35b4b7d5($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '                <th>';
                $value = $context->find('str');
                $buffer .= $this->sectionA13262d8eaf8b6dffde6b9f4a3d635dd($context, $indent, $value);
                $buffer .= '</th>
';
                $buffer .= $indent . '            </tr>
';
                $buffer .= $indent . '            </thead>
';
                $buffer .= $indent . '            <tbody>
';
                $value = $context->find('files');
                $buffer .= $this->section9d06a9c7fe391acb1dbbedae0eeff8a0($context, $indent, $value);
                $buffer .= $indent . '            </tbody>
';
                $buffer .= $indent . '        </table>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9ca7098d4ff70c3c5a696f4d03711721(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            emptyfiles, koperedashboard_backup';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= '
';
                $buffer .= $indent . '            emptyfiles, koperedashboard_backup';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
