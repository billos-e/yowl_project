#!/bin/bash

if ! ([ -z "$1" ]); then
  message=$1
  if (($#==1)); then
    git add .
  else 
    shift
    git add $@
  fi
  git commit -m "$message"
 # git push
else
  echo "No commit message, no add and no push."
fi
