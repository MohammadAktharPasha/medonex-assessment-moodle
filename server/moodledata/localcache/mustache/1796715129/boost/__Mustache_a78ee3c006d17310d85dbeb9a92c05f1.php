<?php

class __Mustache_a78ee3c006d17310d85dbeb9a92c05f1 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div id="kopere-proctoring-modal"
';
        $buffer .= $indent . '     class="kopere-proctoring"
';
        $buffer .= $indent . '     data-kopere-proctoring="container">
';
        $buffer .= $indent . '
';
        $value = $context->find('resume');
        if (empty($value)) {
            
            $buffer .= $indent . '    <div class="kopere-proctoring-start"
';
            $buffer .= $indent . '         data-kopere-proctoring="start">
';
            $buffer .= $indent . '
';
            $buffer .= $indent . '        <h3 class="mb-3">';
            $value = $context->find('str');
            $buffer .= $this->section28f230c0ee4c3614dcaa4b66752c48cd($context, $indent, $value);
            $buffer .= '</h3>
';
            $buffer .= $indent . '
';
            $buffer .= $indent . '        <div class="kopere-proctoring-description mb-3"
';
            $buffer .= $indent . '             data-kopere-proctoring="description">
';
            $buffer .= $indent . '            <div class="alert alert-success mb-0"
';
            $buffer .= $indent . '                 data-kopere-proctoring-description-ready
';
            $buffer .= $indent . '                 style="display:none;">
';
            $buffer .= $indent . '                ';
            $value = $context->find('str');
            $buffer .= $this->section49d330f03c4876bbe01024169403b3c6($context, $indent, $value);
            $buffer .= '
';
            $buffer .= $indent . '            </div>
';
            $buffer .= $indent . '            <div class="alert alert-warning mb-0"
';
            $buffer .= $indent . '                 data-kopere-proctoring-description-pending
';
            $buffer .= $indent . '                 style="display:none;">
';
            $buffer .= $indent . '                <div class="mb-2">
';
            $buffer .= $indent . '                    <strong>';
            $value = $context->find('str');
            $buffer .= $this->sectionD2230a6fded02c1982c8850017551bfb($context, $indent, $value);
            $buffer .= '</strong>
';
            $buffer .= $indent . '                </div>
';
            $buffer .= $indent . '                <ul class="mb-0 pl-3" data-kopere-proctoring-description-list></ul>
';
            $buffer .= $indent . '            </div>
';
            $buffer .= $indent . '        </div>
';
            $buffer .= $indent . '
';
            $buffer .= $indent . '        <div class="kopere-proctoring-policies mb-4"
';
            $buffer .= $indent . '             data-kopere-proctoring="policies">
';
            $value = $context->find('policies');
            $buffer .= $this->sectionDadcf611ea380e5eb0dcd9d1aa65419c($context, $indent, $value);
            $buffer .= $indent . '        </div>
';
            $buffer .= $indent . '
';
            $buffer .= $indent . '        <div class="alert alert-danger" data-kopere-proctoring="start-error" role="alert"
';
            $buffer .= $indent . '             style="display:none;">';
            $value = $context->find('str');
            $buffer .= $this->section43efac373680ea27d20d3241b64102ba($context, $indent, $value);
            $buffer .= '</div>
';
            $buffer .= $indent . '        <div class="kopere-proctoring-actions">
';
            $buffer .= $indent . '            <button type="button"
';
            $buffer .= $indent . '                    id="kopere-proctoring-start-button"
';
            $buffer .= $indent . '                    class="btn btn-primary"
';
            $buffer .= $indent . '                    data-kopere-proctoring="start-button"
';
            $buffer .= $indent . '                    disabled>
';
            $buffer .= $indent . '                ';
            $value = $context->find('str');
            $buffer .= $this->section3bba5abe44b185207e5443a440df4f14($context, $indent, $value);
            $buffer .= '
';
            $buffer .= $indent . '            </button>
';
            $buffer .= $indent . '        </div>
';
            $buffer .= $indent . '    </div>
';
            $buffer .= $indent . '
';
        }
        $value = $context->find('resume');
        $buffer .= $this->sectionB7069fe4e8b6b1a95c8900ff54beb2c2($context, $indent, $value);
        $buffer .= $indent . '    <div class="kopere-proctoring-locked"
';
        $buffer .= $indent . '         data-kopere-proctoring="locked"
';
        $buffer .= $indent . '         style="display:none;">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <h3 class="mb-3 text-danger">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section5f35def4df3ed6ec9d5bf0b99b954dea($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </h3>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="kopere-proctoring-locked-message"
';
        $buffer .= $indent . '             data-kopere-proctoring="locked-message">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->sectionA00445175fc45d344ce5191b9d57ebbe($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '        <div class="mt-4">
';
        $buffer .= $indent . '            <button type="button"
';
        $buffer .= $indent . '                    class="btn btn-secondary"
';
        $buffer .= $indent . '                    data-kopere-proctoring="return-button">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section7f3e29c3ba71d83610508add254eb615($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </button>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="kopere-proctoring-running"
';
        $buffer .= $indent . '         data-kopere-proctoring="running"
';
        $buffer .= $indent . '         style="display:none;">
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '<div id="kopere-proctoring-runtime-messages"
';
        $buffer .= $indent . '     class="kopere-proctoring-runtime-messages"
';
        $buffer .= $indent . '     data-kopere-proctoring="messages"
';
        $buffer .= $indent . '     role="dialog"
';
        $buffer .= $indent . '     aria-modal="true"
';
        $buffer .= $indent . '     aria-labelledby="kopere-proctoring-violation-title"
';
        $buffer .= $indent . '     aria-describedby="kopere-proctoring-violation-content"
';
        $buffer .= $indent . '     style="display:none;">
';
        $buffer .= $indent . '    <div class="kopere-proctoring-runtime-dialog kopere-proctoring-popup"
';
        $buffer .= $indent . '         data-kopere-proctoring-violation>
';
        $buffer .= $indent . '        <h3 id="kopere-proctoring-violation-title"
';
        $buffer .= $indent . '            class="kopere-proctoring-popup__title">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->sectionE82d6a225b6c776f6fa1976746a4984c($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </h3>
';
        $buffer .= $indent . '        <div id="kopere-proctoring-violation-content"
';
        $buffer .= $indent . '             class="kopere-proctoring-runtime-content"
';
        $buffer .= $indent . '             data-kopere-proctoring-violation-content></div>
';
        $buffer .= $indent . '        <div class="kopere-proctoring-runtime-actions">
';
        $buffer .= $indent . '            <button type="button"
';
        $buffer .= $indent . '                    class="btn btn-primary"
';
        $buffer .= $indent . '                    data-kopere-proctoring="dismiss-violation">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section3ab9e638a650130886d130e5e070507e($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </button>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div id="kopere-proctoring-reload-popup"
';
        $buffer .= $indent . '     role="alertdialog"
';
        $buffer .= $indent . '     aria-modal="true"
';
        $buffer .= $indent . '     style="display:none;">
';
        $buffer .= $indent . '    <div style="max-width:520px;width:100%;background:#fff;color:#1f2937;border-radius:12px;padding:24px;box-shadow:0 20px 60px rgba(0,0,0,.45);font-family:Arial,sans-serif;text-align:left;">
';
        $buffer .= $indent . '        <h3 style="margin:0 0 12px 0;font-size:22px;line-height:1.25;color:#b91c1c;">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section48aa2612a1a32a95e4149d8b839b5ba7($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </h3>
';
        $buffer .= $indent . '        <p style="margin:0 0 18px 0;font-size:16px;line-height:1.45;">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section06478beae811b9a565c00b6d1c5d9679($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </p>
';
        $buffer .= $indent . '        <button type="button"
';
        $buffer .= $indent . '                data-kopere-proctoring-reload-button="1"
';
        $buffer .= $indent . '                style="display:inline-block;border:0;border-radius:6px;background:#0f6cbf;color:#fff;padding:10px 16px;font-size:15px;cursor:pointer;">
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->section73d9500e69d5d44377c597fdc7aa2c0e($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </button>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section28f230c0ee4c3614dcaa4b66752c48cd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'start_title, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'start_title, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section49d330f03c4876bbe01024169403b3c6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'description_ready, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'description_ready, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD2230a6fded02c1982c8850017551bfb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'description_pending, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'description_pending, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDadcf611ea380e5eb0dcd9d1aa65419c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                {{{text}}}
            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->find('text'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section43efac373680ea27d20d3241b64102ba(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'access_approval_failed, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'access_approval_failed, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3bba5abe44b185207e5443a440df4f14(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'start_button, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'start_button, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section11a79dd3d6a7f0b7dff90bc488581560(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'access_resume_title, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'access_resume_title, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section06684870a3f177e3fdfd75a9a595c28b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'access_resume_message, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'access_resume_message, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section799da40c29fa806046e40caeafecd3d7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'access_resume_failed, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'access_resume_failed, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1c2fec73b673cdd12a50f5ddf0ba655c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'access_resume_button, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'access_resume_button, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE7b0419295591cd4a997af0baedd7083(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '{{{text}}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $this->resolveValue($context->find('text'), $context);
                $buffer .= ($value === null ? '' : $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB7069fe4e8b6b1a95c8900ff54beb2c2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    <div class="kopere-proctoring-locked kopere-proctoring-resume"
         data-kopere-proctoring="resume" role="dialog" aria-modal="true"
         aria-labelledby="kopere-proctoring-resume-title" style="display:none;">
        <h3 id="kopere-proctoring-resume-title" class="mb-3">
            {{#str}}access_resume_title, local_kopere_proctoring{{/str}}
        </h3>
        <p>{{#str}}access_resume_message, local_kopere_proctoring{{/str}}</p>
        <p class="alert alert-danger" data-kopere-proctoring="resume-error" role="alert"
           style="display:none;">{{#str}}access_resume_failed, local_kopere_proctoring{{/str}}</p>
        <button type="button" class="btn btn-primary" data-kopere-proctoring="resume-button">
            {{#str}}access_resume_button, local_kopere_proctoring{{/str}}
        </button>
    </div>
    <div class="kopere-proctoring-policies" data-kopere-proctoring="policies" hidden>
        {{#policies}}{{{text}}}{{/policies}}
    </div>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    <div class="kopere-proctoring-locked kopere-proctoring-resume"
';
                $buffer .= $indent . '         data-kopere-proctoring="resume" role="dialog" aria-modal="true"
';
                $buffer .= $indent . '         aria-labelledby="kopere-proctoring-resume-title" style="display:none;">
';
                $buffer .= $indent . '        <h3 id="kopere-proctoring-resume-title" class="mb-3">
';
                $buffer .= $indent . '            ';
                $value = $context->find('str');
                $buffer .= $this->section11a79dd3d6a7f0b7dff90bc488581560($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '        </h3>
';
                $buffer .= $indent . '        <p>';
                $value = $context->find('str');
                $buffer .= $this->section06684870a3f177e3fdfd75a9a595c28b($context, $indent, $value);
                $buffer .= '</p>
';
                $buffer .= $indent . '        <p class="alert alert-danger" data-kopere-proctoring="resume-error" role="alert"
';
                $buffer .= $indent . '           style="display:none;">';
                $value = $context->find('str');
                $buffer .= $this->section799da40c29fa806046e40caeafecd3d7($context, $indent, $value);
                $buffer .= '</p>
';
                $buffer .= $indent . '        <button type="button" class="btn btn-primary" data-kopere-proctoring="resume-button">
';
                $buffer .= $indent . '            ';
                $value = $context->find('str');
                $buffer .= $this->section1c2fec73b673cdd12a50f5ddf0ba655c($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '        </button>
';
                $buffer .= $indent . '    </div>
';
                $buffer .= $indent . '    <div class="kopere-proctoring-policies" data-kopere-proctoring="policies" hidden>
';
                $buffer .= $indent . '        ';
                $value = $context->find('policies');
                $buffer .= $this->sectionE7b0419295591cd4a997af0baedd7083($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5f35def4df3ed6ec9d5bf0b99b954dea(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'locked_title, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'locked_title, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA00445175fc45d344ce5191b9d57ebbe(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'locked_default_message, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'locked_default_message, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7f3e29c3ba71d83610508add254eb615(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'locked_return_button, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'locked_return_button, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE82d6a225b6c776f6fa1976746a4984c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'violation_title, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'violation_title, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3ab9e638a650130886d130e5e070507e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'return_button, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'return_button, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section48aa2612a1a32a95e4149d8b839b5ba7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'reload_required_title, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'reload_required_title, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section06478beae811b9a565c00b6d1c5d9679(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'reload_required_message, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'reload_required_message, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section73d9500e69d5d44377c597fdc7aa2c0e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'reload_required_button, local_kopere_proctoring';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'reload_required_button, local_kopere_proctoring';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
